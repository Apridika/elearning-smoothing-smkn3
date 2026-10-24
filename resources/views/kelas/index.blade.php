@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 w-full py-8">

    <!-- NOTIFIKASI -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold flex items-center space-x-2">
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-bold flex items-center space-x-2">
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <!-- HEADER DASHBOARD KELAS -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-black text-[#5B1963]">Daftar Ruang Kelas</h1>
            <p class="text-sm text-slate-500 mt-1">Pilih kelas untuk mulai mengelola pembelajaran atau tugas.</p>
        </div>

        @auth
            @if(Auth::user()->role === 'guru')
            <button onclick="toggleModal('modal-buat-kelas')"
                class="bg-[#FF8A8A] hover:bg-opacity-90 text-white px-5 py-2.5 rounded-2xl font-bold text-sm shadow-lg shadow-[#FF8A8A]/30 transition flex items-center space-x-2">
                <span>+ Buat Kelas Baru</span>
            </button>
            @else
            <button onclick="toggleModal('modal-gabung-kelas')"
                class="bg-[#5B1963] hover:bg-opacity-90 text-white px-5 py-2.5 rounded-2xl font-bold text-sm shadow-lg shadow-[#5B1963]/30 transition flex items-center space-x-2">
                <span>+ Gabung Kelas via Kode</span>
            </button>
            @endif
        @endauth
    </div>

    <!-- GRID DAFTAR KELAS -->
    @if(isset($listKelas) && count($listKelas) > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($listKelas as $kls)
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4">
            <div>
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-bold uppercase tracking-widest bg-[#5B1963]/10 text-[#5B1963px] text-[#5B1963] px-3 py-1 rounded-xl">
                        @if(Auth::user()->role === 'guru')
                        Kode: {{ $kls->kode_kelas }}
                        @else
                        Kelas Aktif
                        @endif
                    </span>
                    <span class="text-xs text-slate-400 font-bold">{{ $kls->members->count() }} Anggota</span>
                </div>
                <h3 class="text-xl font-black text-slate-800">{{ $kls->nama_kelas }}</h3>
                <p class="text-xs text-slate-500 mt-2 line-clamp-2">Pengajar: {{ $kls->guru->name ?? 'Guru' }}</p>
                <p class="text-xs text-slate-400 mt-1 italic">{{ $kls->deskripsi ?? 'Tidak ada deskripsi' }}</p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-400 font-medium">{{ $kls->assignments->count() }} Tugas</span>
                <a href="{{ route('kelas.show', $kls->id) }}"
                    class="bg-[#5B1963] hover:bg-opacity-90 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">
                    Buka Kelas →
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <!-- JIKA BELUM ADA KELAS SAMA SEKALI -->
    <div class="min-h-[50vh] flex flex-col items-center justify-center text-center bg-white rounded-3xl p-8 border border-slate-100 shadow-sm">
        <h2 class="text-xl font-black text-[#5B1963]">Belum Ada Kelas</h2>
        <p class="text-sm text-slate-500 max-w-sm mt-2">
            @if(Auth::user()->role === 'guru')
            Kamu belum membuat kelas. Silakan buat kelas baru untuk mulai mengajar.
            @else
            Kamu belum bergabung ke kelas manapun. Masukkan kode dari guru untuk bergabung.
            @endif
        </p>

        @auth
            @if(Auth::user()->role === 'guru')
            <button onclick="toggleModal('modal-buat-kelas')"
                class="mt-5 bg-[#FF8A8A] text-white px-5 py-2.5 rounded-2xl font-bold text-sm shadow-md transition">
                Buat Kelas Baru
            </button>
            @else
            <button onclick="toggleModal('modal-gabung-kelas')"
                class="mt-5 bg-[#5B1963] text-white px-5 py-2.5 rounded-2xl font-bold text-sm shadow-md transition">
                Gabung Kelas
            </button>
            @endif
        @endauth
    </div>
    @endif

</div>

<!-- MODAL BUAT KELAS -->
<div id="modal-buat-kelas" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-[#5B1963] text-lg">Buat Ruang Kelas Baru</h3>
            <button type="button" onclick="toggleModal('modal-buat-kelas')" class="text-slate-400 font-bold">✕</button>
        </div>
        <form action="{{ route('kelas.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Kelas / Mata Pelajaran</label>
                <input type="text" name="nama_kelas" placeholder="Contoh: X TKJ 1" class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963]" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" placeholder="Keterangan kelas..." class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#5B1963] resize-none"></textarea>
            </div>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="toggleModal('modal-buat-kelas')" class="px-4 py-2 text-sm font-bold text-slate-500">Batal</button>
                <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#5B1963] rounded-xl shadow-md">Buat Kelas</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL GABUNG KELAS -->
<div id="modal-gabung-kelas" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-[#5B1963] text-lg">Gabung Ruang Kelas</h3>
            <button type="button" onclick="toggleModal('modal-gabung-kelas')" class="text-slate-400 font-bold">✕</button>
        </div>
        <form action="{{ route('kelas.join') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Kode Kelas</label>
                <input type="text" name="kode_kelas" placeholder="Masukkan kode 6 digit" class="w-full p-3 rounded-xl border border-slate-200 text-sm uppercase font-mono tracking-widest focus:outline-none focus:border-[#5B1963]" required>
            </div>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="toggleModal('modal-gabung-kelas')" class="px-4 py-2 text-sm font-bold text-slate-500">Batal</button>
                <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#5B1963] rounded-xl shadow-md">Gabung</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal(modalId) {
        document.getElementById(modalId)?.classList.toggle('hidden');
    }
</script>
@endsection