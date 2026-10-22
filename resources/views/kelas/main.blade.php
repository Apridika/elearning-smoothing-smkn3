@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 w-full py-8">

    <!-- NOTIFIKASI SUKSES / ERROR -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-bold flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- KONDISI 1: JIKA BELUM ADA KELAS (EMPTY STATE) --}}
    @if(!$kelas)
        <div class="min-h-[60vh] flex flex-col items-center justify-center text-center bg-white rounded-3xl p-8 border border-slate-100 shadow-sm my-4">
            <div class="w-24 h-24 bg-[#5B1963]/10 text-[#5B1963] rounded-full flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>

            <h2 class="text-2xl font-black text-[#5B1963]">Belum Ada Ruang Kelas</h2>
            <p class="text-sm text-slate-500 max-w-md mt-2 leading-relaxed">
                Kamu belum terhubung atau memiliki ruang kelas aktif saat ini. Silakan buat atau gabung ke kelas untuk memulai pembelajaran online.
            </p>

            @auth
                @if(Auth::user()->role === 'guru')
                    <button onclick="toggleModal('modal-buat-kelas')" class="mt-6 bg-[#FF8A8A] hover:bg-opacity-90 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-[#FF8A8A]/30 transition flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Buat Kelas Baru</span>
                    </button>
                @else
                    <button onclick="toggleModal('modal-gabung-kelas')" class="mt-6 bg-[#5B1963] hover:bg-opacity-90 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-[#5B1963]/30 transition flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Gabung Kelas via Kode</span>
                    </button>
                @endif
            @endauth
        </div>

    {{-- KONDISI 2: JIKA KELAS SUDAH ADA (DASHBOARD KELAS) --}}
    @else
        <!-- BANNER KELAS DINAMIS -->
        <div class="bg-gradient-to-r from-[#5B1963] to-[#4A1250] text-white p-8 rounded-3xl shadow-md relative overflow-hidden mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-[#FF8A8A]/10 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="z-10">
                @if(Auth::user()->role === 'guru')
                    <span class="text-xs font-bold uppercase tracking-widest text-[#FF8A8A]">Kode Kelas: {{ $kelas->kode_kelas }}</span>
                @else
                    <span class="text-xs font-bold uppercase tracking-widest text-[#FF8A8A]">Kelas Aktif</span>
                @endif
                <h1 class="text-3xl font-black mt-1">{{ $kelas->nama_kelas }}</h1>
                <p class="text-sm opacity-80 mt-2">Pengajar: {{ $kelas->guru->name ?? 'Guru' }} • {{ $kelas->deskripsi }}</p>
            </div>

            @auth
                @if(Auth::user()->role === 'guru')
                    <button onclick="toggleModal('modal-buat-kelas')" class="z-10 bg-[#FF8A8A] hover:bg-opacity-90 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg transition flex items-center space-x-2 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Buat Kelas Baru</span>
                    </button>
                @endif
            @endauth
        </div>

        <!-- TAB NAVIGASI -->
        <div class="border-b border-slate-200 mb-6 flex space-x-8 text-sm font-bold">
            <button onclick="switchTab('forum')" id="tab-forum" class="border-b-2 border-[#5B1963] text-[#5B1963] pb-3 transition focus:outline-none">Forum</button>
            <button onclick="switchTab('tugas')" id="tab-tugas" class="border-b-2 border-transparent text-slate-500 hover:text-[#5B1963] pb-3 transition focus:outline-none">Tugas Kelas</button>
            <button onclick="switchTab('anggota')" id="tab-anggota" class="border-b-2 border-transparent text-slate-500 hover:text-[#5B1963] pb-3 transition focus:outline-none">Anggota</button>
        </div>

        <!-- ================= TAB CONTENT: FORUM ================= -->
        <div id="content-forum" class="space-y-6">
            @auth
                @if(Auth::user()->role === 'guru')
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <h3 class="text-sm font-bold text-[#5B1963] mb-3">Buat Pengumuman Baru</h3>
                        <form action="{{ route('post.store', $kelas->id) }}" method="POST">
                            @csrf
                            <textarea name="konten" rows="3" placeholder="Bagikan instruksi atau pengumuman dengan siswa..." class="w-full p-4 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] resize-none" required></textarea>
                            <div class="flex justify-end mt-3">
                                <button type="submit" class="bg-[#5B1963] text-white px-5 py-2 rounded-xl text-sm font-bold hover:bg-opacity-90 transition">Posting Pengumuman</button>
                            </div>
                        </form>
                    </div>
                @endif
            @endauth

            <!-- DAFTAR POSTINGAN FORUM -->
            @forelse($kelas->posts as $post)
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-start space-x-4">
                    <div class="bg-[#5B1963] text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0 uppercase">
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
            @empty
                <div class="bg-white p-8 rounded-2xl text-center text-slate-400 text-sm border border-slate-100">
                    Belum ada pengumuman di forum ini.
                </div>
            @endforelse
        </div>

        <!-- ================= TAB CONTENT: TUGAS ================= -->
        <div id="content-tugas" class="space-y-4 hidden">
            <div class="bg-white p-8 rounded-2xl text-center text-slate-400 text-sm border border-slate-100">
                Fitur Tugas Kelas akan dihubungkan di tahap selanjutnya.
            </div>
        </div>

        <!-- ================= TAB CONTENT: ANGGOTA ================= -->
        <div id="content-anggota" class="space-y-8 hidden">
            <!-- BAGIAN PENGAJAR -->
            <div>
                <div class="flex justify-between items-center border-b border-slate-200 pb-3 mb-4">
                    <h2 class="text-lg font-bold text-[#5B1963]">Pengajar</h2>
                </div>
                <div class="flex items-center space-x-4 px-2 py-2">
                    <div class="bg-[#5B1963] text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm uppercase">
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
                                <div class="bg-[#FF8A8A] text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm uppercase">
                                    {{ substr($member->name, 0, 1) }}
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-slate-800 block">{{ $member->name }}</span>
                                    <span class="text-xs text-slate-400">{{ $member->email }}</span>
                                </div>
                            </div>
                            <!-- <span class="text-xs text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-lg font-medium">Siswa Aktif</span> -->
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
<div id="modal-buat-kelas" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-[#5B1963] text-lg">Buat Ruang Kelas Baru</h3>
            <button type="button" onclick="toggleModal('modal-buat-kelas')" class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
        </div>

        <form action="{{ route('kelas.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Kelas / Mata Pelajaran</label>
                <input type="text" name="nama_kelas" placeholder="Contoh: Praktik Pelurusan Rambut" class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963]" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi / Keterangan Singkat</label>
                <textarea name="deskripsi" rows="3" placeholder="Contoh: SMKN 3 Blitar • Kompatibilitas Smoothing" class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] resize-none"></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="toggleModal('modal-buat-kelas')" class="px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Batal</button>
                <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#5B1963] hover:bg-opacity-90 rounded-xl shadow-md transition">Buat Kelas</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL POPUP: GABUNG KELAS VIA KODE (KHUSUS SISWA) -->
<div id="modal-gabung-kelas" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-[#5B1963] text-lg">Gabung Ruang Kelas</h3>
            <button type="button" onclick="toggleModal('modal-gabung-kelas')" class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
        </div>

        <form action="{{ route('kelas.join') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Kode Kelas</label>
                <input type="text" name="kode_kelas" placeholder="Minta kode kelas 6 digit ke gurumu" class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] uppercase font-mono tracking-widest" required>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="toggleModal('modal-gabung-kelas')" class="px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Batal</button>
                <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#5B1963] hover:bg-opacity-90 rounded-xl shadow-md transition">Gabung Kelas</button>
            </div>
        </form>
    </div>
</div>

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
    }

    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.toggle('hidden');
        }
    }
</script>
@endsection