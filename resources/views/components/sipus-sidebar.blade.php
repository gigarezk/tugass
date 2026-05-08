{{--
    Komponen: <x-sipus-sidebar active="dashboard|kategori|buku|peminjaman|siswa|pengaturan" />
    Menampilkan sidebar navigasi admin dengan link yang aktif sesuai prop `active`.
--}}
@props(['active' => 'dashboard'])

<aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col z-20 shadow-2xl">

    {{-- ── Logo ── --}}
    <div class="px-6 py-5 border-b border-slate-800 flex items-center gap-3">
        <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-700/40">
            <i class="fas fa-book-open text-base text-white"></i>
        </div>
        <div>
            <span class="font-black text-lg tracking-tight">SIPUS</span>
            <span class="text-indigo-400 font-black text-lg">.</span>
            <p class="text-[10px] text-slate-500 font-medium -mt-0.5">Admin Panel v2.0</p>
        </div>
    </div>

    {{-- ── Nav ── --}}
    <nav class="flex-1 mt-4 px-3 space-y-1 overflow-y-auto pb-4">
        <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Utama</p>
        <a href="/layout" class="sidebar-link {{ $active === 'dashboard' ? 'active' : '' }}">
            <i class="fas fa-chart-pie w-4 text-center"></i> Dashboard
        </a>

        <p class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Katalog</p>
        <a href="{{ route('kategori.index') }}" class="sidebar-link {{ $active === 'kategori' ? 'active' : '' }}">
            <i class="fas fa-tags w-4 text-center"></i> Data Kategori
        </a>
        <a href="{{ route('buku.index') }}" class="sidebar-link {{ $active === 'buku' ? 'active' : '' }}">
            <i class="fas fa-book w-4 text-center"></i> Daftar Buku
        </a>

        <p class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Transaksi</p>
        <a href="{{ route('peminjaman.index') }}" class="sidebar-link {{ $active === 'peminjaman' ? 'active' : '' }}">
            <i class="fas fa-book-reader w-4 text-center"></i> Data Peminjaman
        </a>
        <a href="{{ route('denda.index') }}" class="sidebar-link {{ $active === 'denda' ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar w-4 text-center"></i> Laporan Denda
        </a>


        <p class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Pengguna</p>
        <a href="{{ route('siswa.index') }}" class="sidebar-link {{ $active === 'siswa' ? 'active' : '' }}">
            <i class="fas fa-user-graduate w-4 text-center"></i> Data Anggota
        </a>
    </nav>

    {{-- ── Bottom Actions ── --}}
    <div class="px-3 pb-4 pt-3 border-t border-slate-800 flex flex-col gap-1">
        <a href="{{ route('pengaturan.index') }}" class="sidebar-link {{ $active === 'pengaturan' ? 'active' : '' }}">
            <i class="fas fa-cog w-4 text-center"></i> Pengaturan
        </a>
        <form action="{{ route('auth.logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-link w-full text-left text-red-400 hover:bg-red-500/10 hover:text-red-400">
                <i class="fas fa-sign-out-alt w-4 text-center"></i> Akhiri Sesi
            </button>
        </form>
    </div>

</aside>
