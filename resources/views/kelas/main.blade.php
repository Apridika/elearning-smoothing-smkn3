@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 w-full py-8">

    <!-- NOTIFIKASI SUKSES / ERROR (MUNCUL OTOMATIS) -->
    @if(session('success'))
    <div
        class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold flex items-center space-x-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div
        class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-bold flex items-center space-x-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-500" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-bold">
        @foreach($errors->all() as $err)
        <p>{{ $err }}</p>
        @endforeach
    </div>
    @endif

    {{-- KONDISI 1: JIKA BELUM ADA KELAS (EMPTY STATE) --}}
    @if(!$kelas)
    <div
        class="min-h-[60vh] flex flex-col items-center justify-center text-center bg-white rounded-3xl p-8 border border-slate-100 shadow-sm my-4">
        <div class="w-24 h-24 bg-[#5B1963]/10 text-[#5B1963] rounded-full flex items-center justify-center mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>

        <h2 class="text-2xl font-black text-[#5B1963]">Belum Ada Ruang Kelas</h2>
        <p class="text-sm text-slate-500 max-w-md mt-2 leading-relaxed">
            Kamu belum terhubung atau memiliki ruang kelas aktif saat ini. Silakan buat atau gabung ke kelas untuk
            memulai pembelajaran online.
        </p>

        @auth
        @if(Auth::user()->role === 'guru')
        <button onclick="toggleModal('modal-buat-kelas')"
            class="mt-6 bg-[#FF8A8A] hover:bg-opacity-90 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-[#FF8A8A]/30 transition flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Buat Kelas Baru</span>
        </button>
        @else
        <button onclick="toggleModal('modal-gabung-kelas')"
            class="mt-6 bg-[#5B1963] hover:bg-opacity-90 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-[#5B1963]/30 transition flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
            <span>Gabung Kelas via Kode</span>
        </button>
        @endif
        @endauth
    </div>

    {{-- KONDISI 2: JIKA KELAS SUDAH ADA (DASHBOARD KELAS) --}}
    @else
    <!-- BANNER KELAS DINAMIS -->
    <div
        class="bg-gradient-to-r from-[#5B1963] to-[#4A1250] text-white p-8 rounded-3xl shadow-md relative overflow-hidden mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-[#FF8A8A]/10 rounded-full blur-2xl pointer-events-none">
        </div>

        <div class="z-10">
            @if(Auth::user()->role === 'guru')
            <span class="text-xs font-bold uppercase tracking-widest text-[#FF8A8A]">Kode Kelas: {{ $kelas->kode_kelas }}</span>
            @else
            <span class="text-xs font-bold uppercase tracking-widest text-[#FF8A8A]">Kelas Aktif</span>
            @endif
            <h1 class="text-3xl font-black mt-1">{{ $kelas->nama_kelas }}</h1>
            <p class="text-sm opacity-80 mt-2">Pengajar: {{ $kelas->guru->name ?? 'Guru' }} • {{ $kelas->deskripsi }}
            </p>
        </div>

        @auth
        @if(Auth::user()->role === 'guru')
        <button onclick="toggleModal('modal-buat-kelas')"
            class="z-10 bg-[#FF8A8A] hover:bg-opacity-90 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg transition flex items-center space-x-2 flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Buat Kelas Baru</span>
        </button>
        @endif
        @endauth
    </div>

    <!-- TAB NAVIGASI -->
    <div class="border-b border-slate-200 mb-6 flex space-x-8 text-sm font-bold">
        <button onclick="switchTab('forum')" id="tab-forum"
            class="border-b-2 border-[#5B1963] text-[#5B1963] pb-3 transition focus:outline-none">Forum</button>
        <button onclick="switchTab('tugas')" id="tab-tugas"
            class="border-b-2 border-transparent text-slate-500 hover:text-[#5B1963] pb-3 transition focus:outline-none">Tugas
            Kelas</button>
        <button onclick="switchTab('anggota')" id="tab-anggota"
            class="border-b-2 border-transparent text-slate-500 hover:text-[#5B1963] pb-3 transition focus:outline-none">Anggota</button>
    </div>

    <!-- ================= TAB CONTENT: FORUM ================= -->
    <div id="content-forum" class="space-y-6">
        @auth
        @if(Auth::user()->role === 'guru')
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <h3 class="text-sm font-bold text-[#5B1963] mb-3">Buat Pengumuman Baru</h3>
            <form action="{{ route('post.store', $kelas->id) }}" method="POST">
                @csrf
                <textarea name="konten" rows="3" placeholder="Bagikan instruksi atau pengumuman dengan siswa..."
                    class="w-full p-4 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] resize-none"
                    required></textarea>
                <div class="flex justify-end mt-3">
                    <button type="submit"
                        class="bg-[#5B1963] text-white px-5 py-2 rounded-xl text-sm font-bold hover:bg-opacity-90 transition">Posting
                        Pengumuman</button>
                </div>
            </form>
        </div>
        @endif
        @endauth

        <!-- DAFTAR POSTINGAN FORUM -->
@forelse($kelas->posts as $post)
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 space-y-4">
            <div class="flex items-start space-x-4">
                <div
                    class="bg-[#5B1963] text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0 uppercase">
                    {{ substr($post->user->name ?? 'G', 0, 1) }}
                </div>
                <div class="flex-grow">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-slate-800 block">{{ $post->user->name ?? 'Pengguna' }}</span>
                        <span class="text-xs text-slate-400">{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-slate-600 mt-3 text-sm leading-relaxed whitespace-pre-line">{{ $post->konten }}</p>
                </div>
            </div>

            <!-- DAFTAR KOMENTAR & FORM BALASAN -->
            <div class="pt-4 border-t border-slate-100 pl-0 sm:pl-14 space-y-3">
                @if($post->comments && $post->comments->count() > 0)
                <div class="space-y-2.5">
                    @foreach($post->comments as $comment)
                    <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs">
                        <div class="flex justify-between items-center gap-2">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-800">{{ $comment->user->name ?? 'Pengguna' }}</span>
                                @if(($comment->user->role ?? '') === 'guru')
                                <span class="bg-[#5B1963]/10 text-[#5B1963] text-[10px] font-bold px-2 py-0.5 rounded-md">Guru</span>
                                @endif
                            </div>
                            <span class="text-[11px] text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-600 mt-1.5 leading-relaxed whitespace-pre-line">{{ $comment->konten }}</p>
                    </div>
                    @endforeach
                </div>
                @endif

                <form action="{{ route('comment.store', $post->id) }}" method="POST" class="flex items-start gap-2">
                    @csrf
                    <input type="text" name="konten" placeholder="Tulis balasan atau komentar..." required
                        class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#5B1963]">
                    <button type="submit"
                        class="bg-[#5B1963] text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-opacity-90 transition flex-shrink-0">
                        Balas
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white p-8 rounded-2xl text-center text-slate-400 text-sm border border-slate-100">
            Belum ada pengumuman di forum ini.
        </div>
        @endforelse
    </div>

    <!-- ================= TAB CONTENT: TUGAS ================= -->
    <div id="content-tugas" class="space-y-6 hidden">

        <!-- TOMBOL BUAT TUGAS (KHUSUS GURU) -->
        @auth
        @if(Auth::user()->role === 'guru')
        <div class="flex justify-between items-center bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div>
                <h3 class="font-bold text-[#5B1963] text-base">Daftar Tugas Kelas</h3>
                <p class="text-xs text-slate-400 mt-0.5">Berikan tugas praktik atau teori kepada siswa di kelas ini.</p>
            </div>
            <button onclick="toggleModal('modal-buat-tugas')"
                class="bg-[#FF8A8A] hover:bg-opacity-90 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md transition flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Buat Tugas Baru</span>
            </button>
        </div>
        @endif
        @endauth

        <!-- DAFTAR TUGAS -->
        @if(isset($kelas->assignments) && count($kelas->assignments) > 0)
        <div class="space-y-4">
            @foreach($kelas->assignments as $assignment)

            @php
            // Deadline sudah lewat? (dipakai oleh guru dan siswa di bawah)
            $isExpired = $assignment->deadline && now()->greaterThan($assignment->deadline);
            @endphp

            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col md:flex-row flex-wrap justify-between items-start md:items-center gap-4">
                <div class="space-y-1">
                    <div class="flex items-center flex-wrap gap-2">
                        <span class="bg-[#5B1963]/10 text-[#5B1963] text-xs font-bold px-2.5 py-1 rounded-lg">Tugas</span>
                        @if($assignment->deadline)
                        <span class="text-xs text-rose-500 font-medium">Deadline: {{
                            \Carbon\Carbon::parse($assignment->deadline)->format('d M Y, H:i') }}</span>
                        @endif
                        @if($isExpired)
                        <span class="text-[11px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded-md font-bold">Ditutup</span>
                        @endif
                    </div>
                    <h4 class="font-bold text-slate-800 text-lg mt-1">{{ $assignment->judul }}</h4>
                    <p class="text-sm text-slate-600 whitespace-pre-line">{{ $assignment->instruksi }}</p>
                </div>

                <!-- TOMBOL AKSI BERDASARKAN ROLE -->
                <div class="flex items-center space-x-3 w-full md:w-auto justify-end">
                    @auth
                    @if(Auth::user()->role === 'siswa')
                    @php
                    $submission = $assignment->submissions->where('user_id', Auth::id())->first();
                    @endphp

                    @if($submission)
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            @if($submission->is_terlambat)
                            <span
                                class="text-xs bg-amber-50 text-amber-600 px-3 py-2 rounded-xl font-bold border border-amber-200">
                                ⚠️ Dikumpulkan Terlambat
                            </span>
                            @else
                            <span
                                class="text-xs bg-emerald-50 text-emerald-600 px-3 py-2 rounded-xl font-bold border border-emerald-200">
                                ✓ Tepat Waktu
                            </span>
                            @endif

                            {{-- Tombol Edit hanya muncul jika deadline BELUM lewat dan BELUM dinilai --}}
                            @if(!is_null($submission->nilai))
                            <span class="text-[11px] text-slate-500 font-bold italic">Sudah dinilai, tidak dapat diedit.</span>
                            @elseif(!$isExpired)
                            <button onclick="toggleModal('modal-kumpul-tugas-{{ $assignment->id }}')"
                                class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl font-bold text-xs transition">
                                Edit Tugas
                            </button>
                            @else
                            <span class="text-[11px] text-red-500 font-bold italic">Waktu edit telah ditutup.</span>
                            @endif
                        </div>

                        <!-- Kotak Nilai & Catatan Guru -->
                        @if(isset($submission->nilai))
                        <div class="bg-indigo-50/60 border border-indigo-100 p-3 rounded-xl text-xs space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="bg-[#5B1963] text-white font-bold px-2.5 py-0.5 rounded-md text-[11px]">
                                    Nilai: {{ $submission->nilai }}/100
                                </span>
                            </div>
                            <p class="text-slate-600 italic mt-1">
                                <span class="font-bold not-italic text-slate-700">Catatan Guru:</span>
                                "{{ $submission->catatan_guru ?? 'Tidak ada catatan' }}"
                            </p>
                        </div>
                        @else
                        <p class="text-[11px] text-slate-400 italic pl-1">
                            ⏳ Menunggu dinilai oleh guru.
                        </p>
                        @endif
                    </div>
                    @else
                    {{-- Belum pernah kumpul --}}
                    @if(!$isExpired)
                    <button onclick="toggleModal('modal-kumpul-tugas-{{ $assignment->id }}')"
                        class="bg-[#5B1963] hover:bg-opacity-90 text-white px-5 py-2.5 rounded-xl font-bold text-xs shadow-md transition">
                        Kumpulkan Tugas
                    </button>
                    @else
                    <span
                        class="text-xs bg-red-50 text-red-600 px-3 py-2 rounded-xl font-bold border border-red-200 inline-block">
                        🔴 Waktu Pengumpulan Telah Habis
                    </span>
                    @endif
                    @endif
                    @else
                    <!-- Tampilan untuk Guru -->
                    <span class="text-xs bg-slate-100 text-slate-600 px-3 py-2 rounded-xl font-bold">
                        {{ $assignment->submissions->count() }} Siswa Mengumpulkan
                    </span>

                    <button type="button" onclick="toggleModal('modal-edit-tugas-{{ $assignment->id }}')"
                        class="text-slate-700 hover:bg-slate-200 text-xs font-bold px-3 py-2 bg-slate-100 rounded-xl transition">
                        Edit / Perpanjang
                    </button>

                    <form action="{{ route('assignment.destroy', $assignment->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="text-rose-500 hover:text-rose-700 text-xs font-bold px-3 py-2 bg-rose-50 rounded-xl transition">Hapus</button>
                    </form>
                    @endif
                    @endauth
                </div>

                <!-- REKAP PENGUMPULAN UNTUK GURU -->
                @auth
                @if(Auth::user()->role === 'guru')
                <div class="w-full bg-slate-50/70 border border-slate-100 rounded-2xl p-4 space-y-3">
                    <h5 class="text-xs font-bold text-[#5B1963] uppercase tracking-wider">Rekap Pengumpulan Siswa:</h5>
                    <div class="space-y-2">
                        @forelse($assignment->submissions as $sub)
                        <div class="bg-white p-4 rounded-xl border border-slate-100 text-xs shadow-xs space-y-3">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-bold text-slate-800 text-sm">{{ $sub->user->name ?? 'Siswa' }}</span>
                                        @if($sub->is_terlambat)
                                        <span class="text-[10px] bg-amber-50 text-amber-600 px-2 py-0.5 rounded-md font-bold border border-amber-200">Terlambat</span>
                                        @else
                                        <span class="text-[10px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-md font-bold border border-emerald-200">Tepat Waktu</span>
                                        @endif
                                    </div>
                                    <span class="text-slate-400 text-[11px] block">{{ $sub->user->email ?? '-' }}</span>
                                    <p class="text-slate-600 italic mt-1">Catatan Siswa:
                                        "{{ $sub->catatan_siswa ?? 'Tidak ada catatan' }}"</p>
                                </div>

                                <!-- List File Lampiran -->
                                <div>
                                    @if($sub->lampiran_file && is_array($sub->lampiran_file) &&
                                    count($sub->lampiran_file) > 0)
                                    <div class="flex flex-col gap-1.5 items-end">
                                        @foreach($sub->lampiran_file as $file)
                                        <a href="{{ asset('storage/' . $file) }}" target="_blank"
                                            class="bg-[#5B1963] text-white px-2.5 py-1 rounded-lg font-bold hover:bg-opacity-90 transition text-[11px] truncate max-w-[180px]"
                                            title="{{ basename($file) }}">
                                            📁 {{ basename($file) }}
                                        </a>
                                        @endforeach
                                    </div>
                                    @else
                                    <span class="text-slate-400 italic">Tanpa Lampiran</span>
                                    @endif
                                </div>
                            </div>

                            <!-- FORM INPUT NILAI & CATATAN GURU -->
                            <form action="{{ route('submissions.grade', $sub->id) }}" method="POST"
                                class="pt-3 border-t border-slate-100 flex items-center gap-3">
                                @csrf
                                <div class="w-28">
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Nilai (0-100)</label>
                                    <input type="number" name="nilai" value="{{ $sub->nilai }}" min="0" max="100"
                                        required
                                        class="w-full text-xs px-3 py-1.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-[#5B1963]/20 focus:border-[#5B1963]">
                                </div>

                                <div class="flex-1">
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Catatan / Feedback
                                        Guru</label>
                                    <input type="text" name="catatan_guru" value="{{ $sub->catatan_guru }}"
                                        placeholder="Berikan catatan revisi atau apresiasi..."
                                        class="w-full text-xs px-3 py-1.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-[#5B1963]/20 focus:border-[#5B1963]">
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="px-4 py-1.5 bg-slate-800 hover:bg-[#5B1963] text-white text-xs font-bold rounded-lg transition shadow-xs">
                                        Simpan Nilai
                                    </button>
                                </div>
                            </form>
                        </div>
                        @empty
                        <p class="text-xs text-slate-400 italic py-1">Belum ada siswa yang mengumpulkan tugas ini.</p>
                        @endforelse
                    </div>
                </div>
                @endif
                @endauth
            </div>

            <!-- MODAL KUMPUL TUGAS (KHUSUS SISWA PER TUGAS) -->
            @auth
            @if(Auth::user()->role === 'siswa')
            @php
            $submission = $assignment->submissions->where('user_id', Auth::id())->first();
            @endphp
            <div id="modal-kumpul-tugas-{{ $assignment->id }}"
                class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
                <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                        <h3 class="font-bold text-[#5B1963] text-lg">Pengumpulan: {{ $assignment->judul }}</h3>
                        <button type="button" onclick="toggleModal('modal-kumpul-tugas-{{ $assignment->id }}')"
                            class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                    </div>

                    <form action="{{ route('assignment.submit', $assignment->id) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-4"
                        onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerText = 'Mengirim...';">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Catatan / Keterangan
                                Praktik</label>
                            <textarea name="catatan_siswa" rows="3" placeholder="Tuliskan catatan hasil praktik..."
                                class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] resize-none">{{ $submission->catatan_siswa ?? '' }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-2">Lampiran File Tugas</label>

                            <!-- JIKA SISWA SUDAH PERNAH UPLOAD FILE -->
                            @if(isset($submission) && $submission->lampiran_file && is_array($submission->lampiran_file)
                            && count($submission->lampiran_file) > 0)
                            <div class="space-y-2 mb-4">
                                <span class="text-[11px] font-bold text-slate-500 block">File yang sudah dikirim:</span>

                                @foreach($submission->lampiran_file as $index => $file)
                                <div
                                    class="flex items-center justify-between bg-slate-50 p-2.5 rounded-xl border border-slate-200 text-xs">
                                    <a href="{{ asset('storage/' . $file) }}" target="_blank"
                                        class="text-[#5B1963] font-bold hover:underline truncate max-w-[240px]">
                                        📄 File {{ $index + 1 }}: {{ basename($file) }}
                                    </a>

                                    <label
                                        class="flex items-center space-x-1 text-rose-500 font-bold cursor-pointer bg-rose-50 hover:bg-rose-100 px-2.5 py-1 rounded-lg transition text-[11px]">
                                        <input type="checkbox" name="hapus_file_satu[]" value="{{ $file }}"
                                            class="rounded border-rose-300 text-rose-500 focus:ring-rose-400">
                                        <span>✕ Hapus</span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            @endif

                            <!-- INPUT UPLOAD FILE BARU -->
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Tambah / Unggah File Baru</label>
                                <input type="file" name="lampiran_file[]" multiple
                                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#5B1963]/10 file:text-[#5B1963] hover:file:bg-[#5B1963]/20">
                                <p class="text-[10px] text-slate-400">*Bisa pilih banyak file sekaligus (tahan Ctrl).
                                </p>
                            </div>
                        </div>

                        <!-- TOMBOL AKSI -->
                        <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                            <button type="button" onclick="toggleModal('modal-kumpul-tugas-{{ $assignment->id }}')"
                                class="px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Batal</button>
                            <button type="submit"
                                class="px-5 py-2 text-sm font-bold text-white bg-[#5B1963] hover:bg-opacity-90 rounded-xl shadow-md transition">Kirim
                                / Update Tugas</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @endauth

            <!-- MODAL EDIT / PERPANJANG TUGAS (KHUSUS GURU PER TUGAS) -->
            @auth
            @if(Auth::user()->role === 'guru')
            <div id="modal-edit-tugas-{{ $assignment->id }}"
                class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
                <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                        <h3 class="font-bold text-[#5B1963] text-lg">Edit / Perpanjang Tugas</h3>
                        <button type="button" onclick="toggleModal('modal-edit-tugas-{{ $assignment->id }}')"
                            class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                    </div>

                    <form action="{{ route('assignment.update', $assignment->id) }}" method="POST" class="space-y-4"
                        onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Judul Tugas</label>
                            <input type="text" name="judul" value="{{ $assignment->judul }}" required
                                class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Instruksi / Petunjuk
                                Pengerjaan</label>
                            <textarea name="instruksi" rows="3"
                                class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] resize-none">{{ $assignment->instruksi }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Tenggat Waktu (Deadline)</label>
                            <input type="datetime-local" name="deadline"
                                value="{{ $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('Y-m-d\TH:i') : '' }}"
                                class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963]">
                            <p class="text-[10px] text-slate-400 mt-1">
                                Jika tugas sudah ditutup lalu deadline diperpanjang, pengumpulan dibuka kembali dan
                                pengumpulan setelah batas asli ditandai terlambat.
                            </p>
                        </div>

                        <div class="flex justify-end space-x-3 pt-2">
                            <button type="button" onclick="toggleModal('modal-edit-tugas-{{ $assignment->id }}')"
                                class="px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Batal</button>
                            <button type="submit"
                                class="px-5 py-2 text-sm font-bold text-white bg-[#5B1963] hover:bg-opacity-90 rounded-xl shadow-md transition">Simpan
                                Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @endauth
            @endforeach
        </div>
        @else
        <div class="bg-white p-8 rounded-2xl text-center text-slate-400 text-sm border border-slate-100">
            Belum ada tugas yang diberikan di kelas ini.
        </div>
        @endif
    </div>

    <!-- ================= TAB CONTENT: ANGGOTA ================= -->
    <div id="content-anggota" class="space-y-8 hidden">
        <!-- BAGIAN PENGAJAR -->
        <div>
            <div class="flex justify-between items-center border-b border-slate-200 pb-3 mb-4">
                <h2 class="text-lg font-bold text-[#5B1963]">Pengajar</h2>
            </div>
            <div class="flex items-center space-x-4 px-2 py-2">
                <div
                    class="bg-[#5B1963] text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm uppercase">
                    {{ substr($kelas->guru->name ?? 'G', 0, 1) }}
                </div>
                <div>
                    <span class="text-sm font-bold text-slate-800 block">{{ $kelas->guru->name ?? 'Guru Pengampu' }}</span>
                    <span class="text-xs text-slate-400">Pengajar / Admin Kelas</span>
                </div>
            </div>
        </div>

        <!-- BAGIAN SISWA -->
        <div>
            <div class="flex justify-between items-center border-b border-slate-200 pb-3 mb-4">
                <h2 class="text-lg font-bold text-[#5B1963]">Siswa / Anggota Kelas</h2>
                <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full">
                    {{ $kelas->members->count() }} Siswa
                </span>
            </div>

            <div class="space-y-3">
                @forelse($kelas->members as $member)
                <div class="flex items-center justify-between px-2 py-2 border-b border-slate-50 last:border-none">
                    <div class="flex items-center space-x-4">
                        <div
                            class="bg-[#FF8A8A] text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm uppercase">
                            {{ substr($member->name, 0, 1) }}
                        </div>
                        <div>
                            <span class="text-sm font-bold text-slate-800 block">{{ $member->name }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white p-8 rounded-2xl text-center text-slate-400 text-sm border border-slate-100">
                    Belum ada siswa yang bergabung di kelas ini.
                </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

</div>

<!-- MODAL POPUP: BUAT KELAS BARU (KHUSUS GURU) -->
<div id="modal-buat-kelas"
    class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-[#5B1963] text-lg">Buat Ruang Kelas Baru</h3>
            <button type="button" onclick="toggleModal('modal-buat-kelas')"
                class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
        </div>

        <form action="{{ route('kelas.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Kelas / Mata Pelajaran</label>
                <input type="text" name="nama_kelas" placeholder="Contoh: Praktik Pelurusan Rambut"
                    class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963]"
                    required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi / Keterangan Singkat</label>
                <textarea name="deskripsi" rows="3" placeholder="Contoh: SMKN 3 Blitar • Kompatibilitas Smoothing"
                    class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] resize-none"></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="toggleModal('modal-buat-kelas')"
                    class="px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Batal</button>
                <button type="submit"
                    class="px-5 py-2 text-sm font-bold text-white bg-[#5B1963] hover:bg-opacity-90 rounded-xl shadow-md transition">Buat
                    Kelas</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL POPUP: GABUNG KELAS VIA KODE (KHUSUS SISWA) -->
<div id="modal-gabung-kelas"
    class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-[#5B1963] text-lg">Gabung Ruang Kelas</h3>
            <button type="button" onclick="toggleModal('modal-gabung-kelas')"
                class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
        </div>

        <form action="{{ route('kelas.join') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Kode Kelas</label>
                <input type="text" name="kode_kelas" placeholder="Minta kode kelas 6 digit ke gurumu"
                    class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] uppercase font-mono tracking-widest"
                    required>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="toggleModal('modal-gabung-kelas')"
                    class="px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Batal</button>
                <button type="submit"
                    class="px-5 py-2 text-sm font-bold text-white bg-[#5B1963] hover:bg-opacity-90 rounded-xl shadow-md transition">Gabung
                    Kelas</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL POPUP: BUAT TUGAS BARU (KHUSUS GURU) -->
@auth
@if(Auth::user()->role === 'guru' && isset($kelas))
<div id="modal-buat-tugas"
    class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-[#5B1963] text-lg">Buat Tugas Baru</h3>
            <button type="button" onclick="toggleModal('modal-buat-tugas')"
                class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
        </div>

        <form action="{{ route('assignment.store', $kelas->id) }}" method="POST" class="space-y-4"
            onsubmit="this.querySelector('button[type=submit]').disabled = true;">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Judul Tugas</label>
                <input type="text" name="judul" placeholder="Contoh: Praktik Smoothing Bagian Puncak"
                    class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963]"
                    required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Instruksi / Petunjuk Pengerjaan</label>
                <textarea name="instruksi" rows="3"
                    placeholder="Jelaskan langkah-langkah yang harus dikerjakan siswa..."
                    class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] resize-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Tenggat Waktu (Deadline)</label>
                <input type="datetime-local" name="deadline"
                    class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963]">
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="toggleModal('modal-buat-tugas')"
                    class="px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Batal</button>
                <button type="submit" id="btn-submit-tugas"
                    class="px-5 py-2 text-sm font-bold text-white bg-[#5B1963] hover:bg-opacity-90 rounded-xl shadow-md transition">Simpan
                    Tugas</button>
            </div>
        </form>
    </div>
</div>
@endif
@endauth

<!-- SCRIPT JS INTERAKTIF -->
<script>
    function switchTab(tabName) {
        const tabs = ['forum', 'tugas', 'anggota'];
        tabs.forEach(tab => {
            const contentEl = document.getElementById(`content-${tab}`);
            const tabEl = document.getElementById(`tab-${tab}`);
            if (contentEl && tabEl) {
                if (tab === tabName) {
                    contentEl.classList.remove('hidden');
                    tabEl.classList.remove('border-transparent', 'text-slate-500');
                    tabEl.classList.add('border-[#5B1963]', 'text-[#5B1963]');
                } else {
                    contentEl.classList.add('hidden');
                    tabEl.classList.remove('border-[#5B1963]', 'text-[#5B1963]');
                    tabEl.classList.add('border-transparent', 'text-slate-500');
                }
            }
        });

        // Ingat tab terakhir supaya setelah submit form halaman tidak kembali ke Forum
        try { sessionStorage.setItem('tabKelas', tabName); } catch (e) {}
    }

    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.toggle('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        try {
            const tersimpan = sessionStorage.getItem('tabKelas');
            if (tersimpan && document.getElementById(`content-${tersimpan}`)) {
                switchTab(tersimpan);
            }
        } catch (e) {}
    });
</script>
@endsection