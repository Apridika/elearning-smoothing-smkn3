<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Post;
use App\Models\Submission;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClassroomController extends Controller
{
    /**
     * Ambil kelas HANYA jika milik guru yang sedang login.
     * Kalau bukan miliknya (siswa atau guru lain), otomatis 404.
     */
    private function kelasMilikGuru($classroomId): Classroom
    {
        return Classroom::where('id', $classroomId)
            ->where('guru_id', Auth::id())
            ->firstOrFail();
    }

// Menampilkan Daftar Kelas (Dashboard Multi-Kelas)
    public function index()
    {
        $user = Auth::user();

        // Jika Guru: ambil semua kelas yang dia buat.
        // Jika Siswa: ambil semua kelas yang dia ikuti via tabel pivot.
        if ($user->role === 'guru') {
            $listKelas = Classroom::where('guru_id', $user->id)
                ->with(['guru', 'members', 'assignments'])
                ->get(); // Mengambil banyak kelas
        } else {
            $listKelas = Classroom::whereHas('members', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })->with(['guru', 'members', 'assignments'])->get(); // Mengambil banyak kelas
        }

        return view('kelas.index', compact('listKelas')); // Diarahkan ke halaman daftar kelas
    }

    // Menampilkan Detail Ruang Kelas Spesifik Berdasarkan ID
    public function show($classroomId)
    {
        $user = Auth::user();

        // Validasi akses: Pastikan guru pemilik kelas atau siswa adalah anggota kelas ini
        if ($user->role === 'guru') {
            $kelas = Classroom::where('id', $classroomId)
                ->where('guru_id', $user->id)
                ->with(['guru', 'posts.user', 'posts.comments.user', 'members', 'assignments.submissions'])
                ->firstOrFail();
        } else {
            $kelas = Classroom::where('id', $classroomId)
                ->whereHas('members', function ($query) use ($user) {
                    $query->where('users.id', $user->id);
                })
                ->with(['guru', 'posts.user', 'posts.comments.user', 'members', 'assignments.submissions'])
                ->firstOrFail();
        }

        // Tampilkan ke view ruang kelas utama (misal: kelas.main)
        return view('kelas.main', compact('kelas'));
    }

    // Membuat Tugas Baru (Khusus Guru pemilik kelas)
    public function storeAssignment(Request $request, $classroomId)
    {
        $kelas = $this->kelasMilikGuru($classroomId);

        $data = $request->validate([
            'judul'     => 'required|string|max:255',
            'instruksi' => 'nullable|string',
            'deadline'  => 'nullable|date',
        ]);

        Assignment::create([
            'classroom_id'      => $kelas->id,
            'judul'             => $data['judul'],
            'instruksi'         => $data['instruksi'] ?? null,
            'deadline'          => $data['deadline'] ?? null,
            'original_due_date' => $data['deadline'] ?? null, // deadline asli, patokan status terlambat
        ]);

        return redirect()->back()->with('success', 'Tugas kelas berhasil dibuat!');
    }

    // Edit / Perpanjang Tugas (Khusus Guru pemilik kelas)
    public function updateAssignment(Request $request, $assignmentId)
    {
        $data = $request->validate([
            'judul'     => 'required|string|max:255',
            'instruksi' => 'nullable|string',
            'deadline'  => 'nullable|date',
        ]);

        $assignment = Assignment::findOrFail($assignmentId);
        $this->kelasMilikGuru($assignment->classroom_id);

        // Apakah tugas sudah melewati deadline sebelum diedit?
        $sudahLewat = $assignment->deadline && now()->greaterThan($assignment->deadline);

        $assignment->update([
            'judul'     => $data['judul'],
            'instruksi' => $data['instruksi'] ?? null,
            'deadline'  => $data['deadline'] ?? null,
            // Dibuka ulang SETELAH lewat: batas asli dipertahankan (pengumpulan jadi terlambat).
            // Diubah SEBELUM lewat: batas asli ikut diganti (hanya koreksi, bukan perpanjangan).
            'original_due_date' => $sudahLewat
                ? ($assignment->original_due_date ?? $assignment->deadline)
                : ($data['deadline'] ?? null),
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil diperbarui!');
    }

    // Mengumpulkan Tugas (Khusus Siswa anggota kelas)
    public function submitAssignment(Request $request, $assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);

        // Siswa harus anggota kelas dari tugas ini
        $kelas = Classroom::findOrFail($assignment->classroom_id);
        abort_unless($kelas->members()->where('users.id', Auth::id())->exists(), 403);

        // Ambil pengumpulan siswa ini lebih awal
        $submission = Submission::where('assignment_id', $assignmentId)
            ->where('user_id', Auth::id())
            ->first();

        // Kunci jika guru sudah memberi nilai (nilai 0 tetap dihitung sebagai sudah dinilai)
        if ($submission && $submission->nilai !== null) {
            return redirect()->back()->with('error', 'Tugas sudah dinilai oleh guru dan tidak dapat diubah lagi.');
        }

        $now = now();
        // Tugas lama yang belum punya original_due_date memakai deadline sebagai acuan
        $batasAsli = $assignment->original_due_date ?? $assignment->deadline;

        // 1. Kunci total jika deadline (yang mungkin sudah diperpanjang) telah lewat
        if ($assignment->deadline && $now->greaterThan($assignment->deadline)) {
            return redirect()->back()->with('error', 'Waktu pengumpulan tugas ini telah habis dan dikunci oleh sistem.');
        }

        // 2. Terlambat jika sudah lewat deadline ASLI
        $isTerlambat = $batasAsli && $now->greaterThan($batasAsli);

        $request->validate([
            'catatan_siswa'     => 'nullable|string',
            'lampiran_file.*'   => 'nullable|file|max:10240',
            'hapus_file_satu'   => 'nullable|array',
            'hapus_file_satu.*' => 'string',
        ]);

        $sudahAda  = $submission !== null;
        $pathFiles = $submission->lampiran_file ?? [];

        // Hapus file lama yang dicentang siswa (hanya file milik submission-nya sendiri)
        if ($request->has('hapus_file_satu')) {
            $filesToDelete = $request->hapus_file_satu;

            $filteredFiles = [];
            foreach ($pathFiles as $oldFile) {
                if (in_array($oldFile, $filesToDelete)) {
                    if (Storage::disk('public')->exists($oldFile)) {
                        Storage::disk('public')->delete($oldFile);
                    }
                } else {
                    $filteredFiles[] = $oldFile;
                }
            }
            $pathFiles = array_values($filteredFiles);
        }

        // Upload file baru tambahan
        if ($request->hasFile('lampiran_file')) {
            foreach ($request->file('lampiran_file') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $pathFiles[] = $file->storeAs('submissions', $filename, 'public');
            }
        }

        // Simpan atau perbarui data
        Submission::updateOrCreate(
            [
                'assignment_id' => $assignmentId,
                'user_id'       => Auth::id(),
            ],
            [
                'catatan_siswa' => $request->catatan_siswa,
                'lampiran_file' => count($pathFiles) > 0 ? $pathFiles : null,
                'is_terlambat'  => $isTerlambat,
            ]
        );

        return redirect()->back()->with(
            'success',
            $sudahAda ? 'Tugas berhasil diperbarui!' : 'Tugas berhasil dikumpulkan!'
        );
    }

    // Hapus Tugas (Khusus Guru pemilik kelas)
    public function destroyAssignment($id)
    {
        $assignment = Assignment::findOrFail($id);
        $this->kelasMilikGuru($assignment->classroom_id);

        $assignment->delete();

        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }

    // Gabung Kelas via Kode (Khusus Siswa)
    public function joinClassroom(Request $request)
    {
        abort_if(Auth::user()->role === 'guru', 403);

        $request->validate([
            'kode_kelas' => 'required|string',
        ]);

        $kelas = Classroom::where('kode_kelas', strtoupper($request->kode_kelas))->first();

        if (!$kelas) {
            return redirect()->back()->with('error', 'Kode kelas tidak ditemukan!');
        }

        if ($kelas->members()->where('user_id', Auth::id())->exists()) {
            return redirect()->back()->with('error', 'Kamu sudah terdaftar di kelas ini!');
        }

        $kelas->members()->attach(Auth::id());

        return redirect()->back()->with('success', 'Berhasil bergabung ke kelas ' . $kelas->nama_kelas . '!');
    }

    // Simpan Kelas Baru (Khusus Guru)
    public function storeClassroom(Request $request)
    {
        abort_unless(Auth::user()->role === 'guru', 403);

        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
        ]);

        Classroom::create([
            'nama_kelas' => $request->nama_kelas,
            'kode_kelas' => strtoupper(Str::random(6)),
            'deskripsi'  => $request->deskripsi,
            'guru_id'    => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Kelas berhasil dibuat!');
    }

    // Simpan Pengumuman Baru (Khusus Guru pemilik kelas)
    public function storePost(Request $request, $classroomId)
    {
        $kelas = $this->kelasMilikGuru($classroomId);

        $request->validate([
            'konten' => 'required|string',
        ]);

        Post::create([
            'classroom_id' => $kelas->id,
            'user_id'      => Auth::id(),
            'konten'       => $request->konten,
        ]);

        return redirect()->back()->with('success', 'Pengumuman berhasil diposting!');
    }

    // Beri Nilai (Khusus Guru pemilik kelas)
    public function gradeSubmission(Request $request, $submissionId)
    {
        $request->validate([
            'nilai'        => 'required|integer|min:0|max:100',
            'catatan_guru' => 'nullable|string',
        ]);

        $submission = Submission::findOrFail($submissionId);
        $assignment = Assignment::findOrFail($submission->assignment_id);
        $this->kelasMilikGuru($assignment->classroom_id);

        $submission->update([
            'nilai'        => $request->nilai,
            'catatan_guru' => $request->catatan_guru,
        ]);

        return redirect()->back()->with('success', 'Nilai dan catatan berhasil disimpan!');
    }

    // Komentar / Balasan pada Postingan Forum (Siswa anggota kelas atau Guru pemilik kelas)
    public function storeComment(Request $request, $postId)
    {
        $post = Post::with('classroom')->findOrFail($postId);
        $kelas = $post->classroom;
        $userId = Auth::id();

        $isGuruPemilik = $kelas && $kelas->guru_id === $userId;
        $isAnggotaKelas = $kelas && $kelas->members()->where('users.id', $userId)->exists();

        abort_unless($isGuruPemilik || $isAnggotaKelas, 403);

        $data = $request->validate([
            'konten' => 'required|string|max:2000',
        ]);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => $userId,
            'konten'  => $data['konten'],
        ]);

        return redirect()->back()->with('success', 'Balasan berhasil dikirim!');
    }
}