<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            $kelas = Classroom::where('guru_id', $user->id)->with(['guru', 'posts.user', 'members'])->first();
        } else {
            $kelas = Classroom::whereHas('members', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })->with(['guru', 'posts.user', 'members'])->first();
        }

        return view('kelas.main', compact('kelas'));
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
}