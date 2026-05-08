<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Data Siswa | SIPUS Admin" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="siswa" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Manajemen <span class="text-indigo-600">Anggota Perpustakaan</span></h1>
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
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Data Anggota (Siswa)</h2>
                    <p class="text-slate-500 text-sm mt-1">Kelola profil siswa yang memiliki hak akses perpustakaan.</p>
                </div>
                <a href="{{ route('siswa.add') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 whitespace-nowrap">
                    <i class="fas fa-user-plus"></i>
                    Tambah Anggota
                </a>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-indigo-500 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600">
                            <i class="fas fa-users text-sm"></i>
                        </div>
                        <h3 class="font-bold text-slate-800">Total Data: <span class="text-indigo-600">{{ count($siswas) }}</span> Siswa terdaftar</h3>
                    </div>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" id="searchInput" placeholder="Cari NIS / Nama..." class="pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 w-64 bg-white">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="siswaTable">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                <th class="py-4 px-6 font-bold">#</th>
                                <th class="py-4 px-6 font-bold">Profil Siswa</th>
                                <th class="py-4 px-6 font-bold">Jenjang/Kelas</th>
                                <th class="py-4 px-6 font-bold">Jurusan</th>
                                <th class="py-4 px-6 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($siswas as $index => $siswa)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="py-4 px-6 text-slate-500 font-medium">{{ $index + 1 }}</td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm flex-shrink-0">
                                            {{ substr($siswa->nama, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 text-sm">{{ $siswa->nama }}</div>
                                            <div class="text-slate-500 text-xs flex items-center gap-1">
                                                <i class="fas fa-id-card text-indigo-400"></i> NIS: <span class="font-mono bg-slate-100 px-1 rounded">{{ $siswa->nis ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-3 py-1 bg-slate-100 text-slate-700 rounded-lg text-xs font-bold border border-slate-200">
                                        <i class="fas fa-chalkboard-teacher mr-1 text-slate-400"></i> {{ $siswa->kelas ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-slate-600 font-medium text-sm">
                                    <i class="fas fa-laptop-code text-slate-400 mr-1.5"></i>{{ $siswa->jurusan ?? '-' }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('siswa.edit', $siswa->id) }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-500 hover:text-white transition-colors" title="Edit Data">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="inline-block swal-confirm-form" data-message="Sistem:\\nApakah Anda yakin ingin menghapus secara permanen riwayat keanggotaan '{{ addslashes($siswa->nama) }}'?\\n(Catatan: Pastikan tidak ada konflik peminjaman)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus Anggota">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <span class="group-hover:hidden text-slate-400 text-xs italic">Arahkan</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-16 px-6 text-center">
                                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-slate-100 text-slate-400 mb-3">
                                        <i class="fas fa-users-slash text-2xl"></i>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-700">Belum ada data anggota</h3>
                                    <p class="text-slate-500 text-sm mt-1">Silakan daftarkan siswa pertama Anda ke dalam sistem perpustakaan.</p>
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

<script>
    // Date initialized via component component head

    document.getElementById('searchInput').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#siswaTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    document.querySelectorAll('.swal-confirm-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            let rawMsg = this.getAttribute('data-message');
            let htmlMsg = rawMsg.replace(/\\n/g, '<br>');
            Swal.fire({
                title: 'Hapus Anggota?',
                html: htmlMsg,
                icon: 'warning',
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
