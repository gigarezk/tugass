<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Laporan Denda | SIPUS Admin" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="denda" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Laporan <span class="text-indigo-600">Pendapatan Denda</span></h1>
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
            <!-- Header & Stats Widget -->
            <div class="mb-6 flex flex-col gap-6">
                <!-- Page Info -->
                <div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Riwayat Pembayaran Denda</h2>
                    <p class="text-slate-500 text-sm mt-1">Laporan rekapitulasi pembayaran denda dari keterlambatan pengembalian buku.</p>
                </div>
                
                <!-- Stats Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 border-l-4 border-l-emerald-500 relative overflow-hidden">
                        <i class="fas fa-wallet text-6xl text-emerald-50 absolute -right-2 -bottom-2 transform rotate-12"></i>
                        <p class="text-sm font-bold text-slate-500 uppercase tracking-widest mb-1 relative z-10">Total Keseluruhan</p>
                        <h3 class="text-3xl font-black text-slate-800 relative z-10">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    </div>

                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 border-l-4 border-l-sky-500 relative overflow-hidden">
                         <i class="fas fa-calendar-alt text-6xl text-sky-50 absolute -right-2 -bottom-2 transform rotate-12"></i>
                        <p class="text-sm font-bold text-slate-500 uppercase tracking-widest mb-1 relative z-10">Pendapatan Bulan Ini</p>
                        <h3 class="text-3xl font-black text-slate-800 relative z-10">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center text-rose-600">
                            <i class="fas fa-file-invoice-dollar text-sm"></i>
                        </div>
                        <h3 class="font-bold text-slate-800">Riwayat Transaksi: <span class="text-rose-600">{{ count($dendas) }}</span> Data</h3>
                    </div>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" id="searchInput" placeholder="Cari data..." class="pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 w-64 bg-white">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="dendaTable">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                <th class="py-4 px-6 font-bold">#</th>
                                <th class="py-4 px-6 font-bold">Buku & Peminjam</th>
                                <th class="py-4 px-6 font-bold">Tanggal Dikembalikan</th>
                                <th class="py-4 px-6 font-bold text-center">Keterlambatan</th>
                                <th class="py-4 px-6 font-bold text-right">Jumlah Denda</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($dendas as $index => $denda)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="py-4 px-6 text-slate-500 font-medium whitespace-nowrap">{{ $index + 1 }}</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-800 text-sm mb-0.5">{{ $denda->buku_judul }}</div>
                                    <div class="text-slate-500 flex items-center gap-1.5 text-xs">
                                        <i class="fas fa-user-graduate text-rose-400"></i> {{ $denda->siswa_nama }}
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-slate-600">
                                    <div class="font-semibold">{{ \Carbon\Carbon::parse($denda->tanggal_dikembalikan)->translatedFormat('d M Y') }}</div>
                                    <div class="text-xs text-slate-400 mt-1">Jatuh Tempo: {{ \Carbon\Carbon::parse($denda->tanggal_kembali_seharusnya)->translatedFormat('d M Y') }}</div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-rose-100 text-rose-700 text-xs font-bold border border-rose-200">
                                        <i class="fas fa-clock mr-1"></i> {{ $denda->hari_terlambat }} Hari
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right font-black text-slate-800 text-base">
                                    Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-16 px-6 text-center">
                                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-slate-100 text-slate-400 mb-3">
                                        <i class="fas fa-check-circle text-2xl"></i>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-700">Belum ada riwayat denda</h3>
                                    <p class="text-slate-500 text-sm mt-1">Semua peminjaman telah dikembalikan tepat waktu.</p>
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
    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#dendaTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
</body>
</html>
