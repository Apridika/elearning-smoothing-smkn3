@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 w-full py-8">

    {{-- KONDISI 1: JIKA KELAS BELUM ADA (EMPTY STATE) --}}
    @if(!isset($kelas) || !$kelas)
        <div class="min-h-[60vh] flex flex-col items-center justify-center text-center bg-white rounded-3xl p-8 border border-slate-100 shadow-sm my-4">
            
            <!-- Ilustrasi / Icon Empty State -->
            <div class="w-24 h-24 bg-[#5B1963]/10 text-[#5B1963] rounded-full flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>

            <!-- Pesan Halaman Kosong -->
            <h2 class="text-2xl font-black text-[#5B1963]">Belum Ada Ruang Kelas</h2>
            <p class="text-sm text-slate-500 max-w-md mt-2 leading-relaxed">
                Kamu belum terhubung atau memiliki ruang kelas aktif saat ini. Silakan buat kelas baru untuk memulai pembelajaran online.
            </p>

            <!-- Aksi Berdasarkan Role -->
            @auth
                @if(Auth::user()->role === 'guru')
                    <!-- Tombol Khusus Guru -->
                    <button onclick="alert('Buka Modal Form Buat Kelas Baru')" class="mt-6 bg-[#FF8A8A] hover:bg-opacity-90 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-[#FF8A8A]/30 transition flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Buat Kelas Baru</span>
                    </button>
                @else
                    <!-- Tombol Khusus Siswa -->
                    <button onclick="alert('Buka Modal Gabung Kode Kelas')" class="mt-6 bg-[#5B1963] hover:bg-opacity-90 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-[#5B1963]/30 transition flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Gabung Kelas via Kode</span>
                    </button>
                @endif
            @endauth

        </div>

    {{-- KONDISI 2: JIKA KELAS SUDAH ADA (TAMPILKAN DASHBOARD KELAS) --}}
    @else
        
        <!-- BANNER KELAS -->
        <div class="bg-gradient-to-r from-[#5B1963] to-[#4A1250] text-white p-8 rounded-3xl shadow-md relative overflow-hidden mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-[#FF8A8A]/10 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="z-10">
                <span class="text-xs font-bold uppercase tracking-widest text-[#FF8A8A]">Kelas XI Kecantikan</span>
                <h1 class="text-3xl font-black mt-1">Praktik Pelurusan Rambut 2026</h1>
                <p class="text-sm opacity-80 mt-2">SMKN 3 Blitar • Kompatibilitas Smoothing & Keratin</p>
            </div>
        </div>

        <!-- TAB NAVIGASI -->
        <div class="border-b border-slate-200 mb-6 flex space-x-8 text-sm font-bold">
            <button onclick="switchTab('forum')" id="tab-forum" class="border-b-2 border-[#5B1963] text-[#5B1963] pb-3 transition focus:outline-none">Forum</button>
            <button onclick="switchTab('tugas')" id="tab-tugas" class="border-b-2 border-transparent text-slate-500 hover:text-[#5B1963] pb-3 transition focus:outline-none">Tugas Kelas</button>
            <button onclick="switchTab('anggota')" id="tab-anggota" class="border-b-2 border-transparent text-slate-500 hover:text-[#5B1963] pb-3 transition focus:outline-none">Anggota</button>
        </div>

        <!-- TAB FORUM -->
        <div id="content-forum" class="space-y-6">
            @auth
                @if(Auth::user()->role === 'guru')
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <h3 class="text-sm font-bold text-[#5B1963] mb-3">Buat Pengumuman Baru</h3>
                        <form action="#" method="POST">
                            @csrf
                            <textarea name="konten" rows="3" placeholder="Bagikan pengumuman..." class="w-full p-4 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] resize-none" required></textarea>
                            <div class="flex justify-end mt-3">
                                <button type="submit" class="bg-[#5B1963] text-white px-5 py-2 rounded-xl text-sm font-bold hover:bg-opacity-90 transition">Posting Pengumuman</button>
                            </div>
                        </form>
                    </div>
                @endif
            @endauth
        </div>

        <!-- TAB TUGAS -->
        <div id="content-tugas" class="space-y-4 hidden">
            <p class="text-slate-500 text-sm">Daftar tugas kelas akan muncul di sini.</p>
        </div>

        <!-- TAB ANGGOTA -->
        <div id="content-anggota" class="space-y-6 hidden">
            <p class="text-slate-500 text-sm">Daftar anggota kelas akan muncul di sini.</p>
        </div>

    @endif

</div>

<!-- SCRIPT PENGATUR TAB INTERAKTIF -->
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
</script>
@endsection