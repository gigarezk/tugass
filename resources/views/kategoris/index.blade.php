<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Kategori Buku | SIPUS Admin" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="kategori" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Manajemen <span class="text-indigo-600">Kategori Koleksi</span></h1>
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

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-slate-100">

            <!-- Page Title -->
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Kategori Buku</h2>
                    <p class="text-slate-500 text-sm mt-1">Kelola jenis-jenis klasifikasi buku perpustakaan.</p>
                </div>
                <a href="{{ route('kategori.add') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 whitespace-nowrap">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Kategori
                </a>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-indigo-500 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600">
                            <i class="fas fa-tags text-sm"></i>
                        </div>
                        <h3 class="font-bold text-slate-800">Total Data: <span class="text-indigo-600">{{ count($kategoris) }}</span> Kategori</h3>
                    </div>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" id="searchInput" placeholder="Cari nama kategori..." class="pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 w-64 bg-white">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap" id="kategoriTable">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="py-4 px-6 font-bold text-slate-500 uppercase tracking-wider w-16">No</th>
                                <th class="py-4 px-6 font-bold text-slate-500 uppercase tracking-wider">Nama Kategori</th>
                                <th class="py-4 px-6 font-bold text-slate-500 uppercase tracking-wider">Keterangan</th>
                                <th class="py-4 px-6 font-bold text-slate-500 uppercase tracking-wider text-center w-24">Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($kategoris as $index => $kat)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-6 text-slate-600 font-medium">{{ $index + 1 }}</td>
                                <td class="py-4 px-6 font-bold text-slate-800">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600">
                                            <i class="fas fa-tag text-xs"></i>
                                        </div>
                                        {{ $kat->nama_kategori }}
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-slate-500">
                                    {{ Str::limit($kat->keterangan ?? '-', 60) }}
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('kategori.edit', $kat->id) }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-500 hover:text-white transition-colors" title="Edit">
                                            <i class="fas fa-pen text-xs"></i>
                                        </a>
                                        <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST" class="delete-form m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-delete w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-16 px-6 text-center text-slate-400">
                                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-slate-100 text-slate-300 mb-3">
                                        <i class="fas fa-tags text-2xl"></i>
                                    </div>
                                    <p class="font-medium">Belum ada data kategori tersimpan.</p>
                                    <p class="text-xs mt-1">Klik tombol "Tambah Kategori" untuk memulai.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", confirmButtonColor: '#4f46e5', timer: 3000 });
    });
</script>
@endif

<script>
    // Date initialized via component component head

    // Live search
    document.getElementById('searchInput').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#kategoriTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            Swal.fire({
                title: 'Hapus Kategori?',
                text: 'Data yang terhapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { form.submit(); }
            });
        });
    });
</script>
</body>
</html>