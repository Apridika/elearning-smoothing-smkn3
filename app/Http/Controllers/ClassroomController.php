<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Post;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClassroomController extends Controller
{
    // Menampilkan Halaman Ruang Kelas
    public function index()
    {
        $user = Auth::user();

        // Jika Guru: ambil kelas yang dia buat.
        // Jika Siswa: ambil kelas yang dia ikuti via tabel pivot.
        if ($user->role === 'guru') {
            $kelas = Classroom::where('guru_id', $user->id)->with(['guru', 'posts.user', 'members', 'assignments.submissions'])->first();
        } else {
            $kelas = Classroom::whereHas('members', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })->with(['guru', 'posts.user', 'members', 'assignments.submissions'])->first();
        }

        return view('kelas.main', compact('kelas'));
    }

    // Fungsi Membuat Tugas Baru (Khusus Guru)
    public function storeAssignment(Request $request, $classroomId)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'instruksi' => 'nullable|string',
            'deadline'  => 'nullable|date',
        ]);

        Assignment::create([
            'classroom_id' => $classroomId,
            'judul'        => $request->judul,
            'instruksi'    => $request->instruksi,
            'deadline'     => $request->deadline,
        ]);

        return redirect()->back()->with('success', 'Tugas kelas berhasil dibuat!');
    }

    // Fungsi Mengumpulkan Tugas (Khusus Siswa)
    public function submitAssignment(Request $request, $assignmentId)
{
    $request->validate([
        'catatan_siswa' => 'nullable|string',
        'lampiran_file.*' => 'nullable|file|max:10240',
        'hapus_file_satu' => 'nullable|array', // Menangkap array file yang dicentang silang
    ]);

    $submission = Submission::where('assignment_id', $assignmentId)
                            ->where('user_id', Auth::id())
                            ->first();

    // Ambil daftar file lama yang sudah ada sebelumnya
    $pathFiles = $submission->lampiran_file ?? [];

    // 1. JIKA ADA FILE LAMA YANG DICENTANG HAPUS OLEH SISWA
    if ($request->has('hapus_file_satu')) {
        $filesToDelete = $request->hapus_file_satu; // Array path file yang dipilih untuk dihapus
        
        // Filter array: simpan file yang TIDAK dicentang, hapus file yang dicentang
        $filteredFiles = [];
        foreach ($pathFiles as $oldFile) {
            if (in_array($oldFile, $filesToDelete)) {
                // Hapus file fisik secara permanen dari folder storage/app/public/
                if (Storage::disk('public')->exists($oldFile)) {
                    Storage::disk('public')->delete($oldFile);
                }
            } else {
                $filteredFiles[] = $oldFile;
            }
        }
        $pathFiles = array_values($filteredFiles); // Perbarui array
    }

    // 2. JIKA SISWA MENGUPLOAD FILE BARU TAMBAHAN
    if ($request->hasFile('lampiran_file')) {
        foreach ($request->file('lampiran_file') as $file) {
            // Ambil nama asli file (contoh: "Tugas Praktik Jaringan.pdf")
            $originalName = $file->getClientOriginalName();
            
            // Opsional: Untuk mencegah bentrok jika ada 2 siswa mengupload nama file yang sama persis,
            // kita bisa menambahkan angka unik di depannya (misal: "1712345678_Tugas Praktik Jaringan.pdf").
            // Tapi kalau mau murni nama aslinya saja, gunakan baris di bawah ini:
            $filename = time() . '_' . $originalName; // Kombinasi waktu + nama asli supaya tetap aman dari bentrok

            // Simpan file ke folder public/submissions dengan nama tersebut
            $path = $file->storeAs('submissions', $filename, 'public');

            $pathFiles[] = $path;
        }
    }

    // 3. Simpan atau perbarui data ke database
    Submission::updateOrCreate(
        [
            'assignment_id' => $assignmentId,
            'user_id'       => Auth::id(),
        ],
        [
            'catatan_siswa' => $request->catatan_siswa,
            'lampiran_file' => count($pathFiles) > 0 ? $pathFiles : null, // Jika kosong jadi null
        ]
    );

    return redirect()->back()->with('success', 'Tugas berhasil diperbarui!');
}

    public function destroyAssignment($id)
    {
        $assignment = Assignment::findOrFail($id);
        $assignment->delete();

        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }

    // Fungsi Gabung Kelas via Kode (Khusus Siswa)
    public function joinClassroom(Request $request)
    {
        $request->validate([
            'kode_kelas' => 'required|string',
        ]);

        $kelas = Classroom::where('kode_kelas', strtoupper($request->kode_kelas))->first();

        // Cek jika kode kelas tidak ditemukan
        if (!$kelas) {
            return redirect()->back()->with('error', 'Kode kelas tidak ditemukan!');
        }

        // Cek apakah siswa sudah terdaftar di kelas ini
        if ($kelas->members()->where('user_id', Auth::id())->exists()) {
            return redirect()->back()->with('error', 'Kamu sudah terdaftar di kelas ini!');
        }

        // Hubungkan siswa ke kelas via tabel pivot classroom_user
        $kelas->members()->attach(Auth::id());

        return redirect()->back()->with('success', 'Berhasil bergabung ke kelas ' . $kelas->nama_kelas . '!');
    }

    // Simpan Kelas Baru (Khusus Guru)
    public function storeClassroom(Request $request)
    {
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

    // Simpan Posting Pengumuman Baru (Khusus Guru)
    public function storePost(Request $request, $classroomId)
    {
        $request->validate([
            'konten' => 'required|string',
        ]);

        Post::create([
            'classroom_id' => $classroomId,
            'user_id'      => Auth::id(),
            'konten'       => $request->konten,
        ]);

        return redirect()->back()->with('success', 'Pengumuman berhasil diposting!');
    }

    public function gradeSubmission(Request $request, $submissionId)
    {
        $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
            'catatan_guru' => 'nullable|string',
        ]);

        $submission = Submission::findOrFail($submissionId);
        
        $submission->update([
            'nilai' => $request->nilai,
            'catatan_guru' => $request->catatan_guru,
        ]);

        return redirect()->back()->with('success', 'Nilai dan catatan berhasil disimpan!');
    }

}