<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Daftar Buku | SIPUS Admin" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="buku" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Manajemen <span class="text-indigo-600">Koleksi Buku</span></h1>
                <p class="text-xs text-slate-400 mt-0.5" id="live-date">Memuat tanggal...</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:flex items-center gap-1.5 text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100 px-3 py-1.5 rounded-full">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                    Sistem Online
                </span>
                <div class="w-9 h-9 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-black text-sm">A</div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-slate-100">

            @if(session('success'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", timer: 3000, showConfirmButton: false });
                });
            </script>
            @endif

            <!-- Page Header -->
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Katalog Daftar Buku</h2>
                    <p class="text-slate-500 text-sm mt-1">Daftar semua koleksi buku yang tersedia di perpustakaan saat ini.</p>
                </div>
                <a href="{{ route('buku.add') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 whitespace-nowrap">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Buku
                </a>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-indigo-500 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600">
                            <i class="fas fa-book text-sm"></i>
                        </div>
                        <h3 class="font-bold text-slate-800">Total Data: <span class="text-indigo-600">{{ method_exists($bukus, 'total') ? $bukus->total() : count($bukus ?? []) }}</span> Buku</h3>
                    </div>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" id="searchInput" placeholder="Cari judul / penulis..." class="pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 w-64 bg-white">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="bukuTable">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                <th class="py-4 px-6 font-bold">#</th>
                                <th class="py-4 px-6 font-bold">Keterangan Buku</th>
                                <th class="py-4 px-6 font-bold">Kategori</th>
                                <th class="py-4 px-6 font-bold">Nomor Rak</th>
                                <th class="py-4 px-6 font-bold">Tahun / Stok</th>
                                <th class="py-4 px-6 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($bukus as $index => $buku)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="py-4 px-6 text-slate-500 font-medium">{{ (method_exists($bukus, 'firstItem') ? $bukus->firstItem() : 1) + $index }}</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-800 text-sm mb-0.5">{{ $buku->judul }}</div>
                                    <div class="text-slate-500 flex items-center gap-1.5 text-xs">
                                        <i class="fas fa-pen-nib text-slate-400"></i> {{ $buku->penulis }}
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold border border-indigo-100">
                                        {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    @if($buku->rak)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 rounded-full text-xs font-bold border border-amber-100">
                                            <i class="fas fa-archive text-amber-500 text-xs"></i>
                                            {{ $buku->rak->nama_rak }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-xs italic">— Belum ada rak —</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-slate-700 font-medium text-xs"><i class="far fa-calendar-alt text-slate-400 mr-1.5"></i>{{ $buku->tahun_terbit }}</div>
                                    <div class="text-slate-500 mt-1 text-xs"><i class="fas fa-box text-slate-400 mr-1.5"></i>{{ $buku->stok }} Tersedia</div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('buku.edit', $buku->id) }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-500 hover:text-white transition-colors" title="Edit">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="inline-block swal-confirm-form" data-message="Apakah Anda yakin ingin menghapus buku '{{ addslashes($buku->judul) }}' permanen dari sistem?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <span class="group-hover:hidden text-slate-400 text-xs italic">Arahkan kursor</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-16 px-6 text-center">
                                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-slate-100 text-slate-400 mb-3">
                                        <i class="fas fa-folder-open text-2xl"></i>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-700">Belum ada buku</h3>
                                    <p class="text-slate-500 text-sm mt-1">Katalog perpustakaan saat ini masih kosong.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(count($bukus) > 0)
                <div class="p-4 border-t border-slate-100 bg-slate-50 text-xs text-slate-500 flex justify-between items-center font-medium">
                    @if(method_exists($bukus, 'links'))
                        {{ $bukus->links('pagination::tailwind') }}
                    @else
                        Menampilkan seluruh data buku aktif di sistem.
                    @endif
                </div>
                @endif
            </div>

        </main>
    </div>
</div>

<script>
    // Date initialized via component component head

    // Live search
    document.getElementById('searchInput').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#bukuTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    document.querySelectorAll('.swal-confirm-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            let rawMsg = this.getAttribute('data-message');
            let htmlMsg = rawMsg.replace(/\\n/g, '<br>');
            Swal.fire({
                title: 'Hapus Buku?',
                html: htmlMsg,
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus Permanen!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { this.submit(); }
            });
        });
    });
</script>
</body>
</html>