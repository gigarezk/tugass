<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Daftar Peminjaman | SIPUS Admin" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="peminjaman" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Manajemen <span class="text-indigo-600">Transaksi Peminjaman</span></h1>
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
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Data Peminjaman</h2>
                    <p class="text-slate-500 text-sm mt-1">Daftar riwayat transaksi buku yang sedang dipinjam atau sudah dikembalikan.</p>
                </div>
                <a href="{{ route('peminjaman.add') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 whitespace-nowrap">
                    <i class="fas fa-plus-circle"></i>
                    Catat Peminjaman
                </a>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-indigo-500 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600">
                            <i class="fas fa-book-reader text-sm"></i>
                        </div>
                        <h3 class="font-bold text-slate-800">Total Data: <span class="text-indigo-600">{{ count($peminjamans) }}</span> Transaksi</h3>
                    </div>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" id="searchInput" placeholder="Cari data..." class="pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 w-64 bg-white">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="pinjamTable">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                <th class="py-4 px-6 font-bold">#</th>
                                <th class="py-4 px-6 font-bold">Buku & Peminjam</th>
                                <th class="py-4 px-6 font-bold">Periode</th>
                                <th class="py-4 px-6 font-bold">Status</th>
                                <th class="py-4 px-6 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($peminjamans as $index => $pinjam)
                            @php
                                $isLate = false;
                                $daysLate = 0;

                                if ($pinjam->status == 'dipinjam' && $pinjam->tanggal_kembali) {
                                    $dueDate = \Carbon\Carbon::parse($pinjam->tanggal_kembali)->startOfDay();
                                    $today = \Carbon\Carbon::now()->startOfDay();
                                    if ($today->greaterThan($dueDate)) {
                                        $isLate = true;
                                        $daysLate = $today->diffInDays($dueDate);
                                    }
                                }
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="py-4 px-6 text-slate-500 font-medium">{{ $index + 1 }}</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-800 text-sm mb-0.5">{{ optional($pinjam->buku)->judul ?? '-' }}</div>
                                    <div class="text-slate-500 flex items-center gap-1.5 text-xs">
                                        <i class="fas fa-user-graduate text-indigo-400"></i> {{ optional($pinjam->siswa)->nama ?? '-' }}
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-slate-700 font-medium text-xs"><i class="far fa-calendar-check text-emerald-500/70 mr-1.5"></i>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->translatedFormat('d M Y') }}</div>
                                    <div class="text-slate-500 mt-1 text-xs">
                                        <i class="far fa-calendar-times text-slate-400 mr-1.5"></i>
                                        {{ $pinjam->tanggal_kembali ? \Carbon\Carbon::parse($pinjam->tanggal_kembali)->translatedFormat('d M Y') : 'Belum kembali' }}
                                    </div>
                                    @if($isLate)
                                    <div class="mt-1.5 inline-flex items-center px-2 py-0.5 rounded bg-red-100 text-red-700 text-[10px] font-bold border border-red-200 animate-pulse">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Telat {{ $daysLate }} Hari
                                    </div>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @if($pinjam->status == 'dipinjam')
                                        <div class="flex flex-col gap-1.5 items-start">
                                            <span class="px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-xs font-bold border border-orange-100">
                                                <i class="fas fa-clock mr-1"></i> Dipinjam
                                            </span>
                                            @if($isLate)
                                            <span class="px-2 py-0.5 bg-rose-50 text-rose-600 rounded-lg text-xs font-black border border-rose-200" data-denda-days="{{ $daysLate }}">
                                                <i class="fas fa-money-bill-wave mr-1"></i> <span>Menghitung...</span>
                                            </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-bold border border-emerald-100">
                                            <i class="fas fa-check mr-1"></i> Dikembalikan
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        @if($pinjam->status == 'dipinjam')
                                        <form action="{{ route('peminjaman.return', $pinjam->id) }}" method="POST" class="inline-block swal-confirm-form" data-late-days="{{ $daysLate }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-colors" title="Konfirmasi Buku Kembali">
                                                <i class="fas fa-undo text-xs"></i>
                                            </button>
                                        </form>
                                        @endif
                                        <a href="{{ route('peminjaman.edit', $pinjam->id) }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-500 hover:text-white transition-colors" title="Edit/Update Status">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                    </div>
                                    <span class="group-hover:hidden text-slate-400 text-xs italic">Arahkan</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-16 px-6 text-center">
                                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-slate-100 text-slate-400 mb-3">
                                        <i class="fas fa-receipt text-2xl"></i>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-700">Belum ada riwayat transaksi</h3>
                                    <p class="text-slate-500 text-sm mt-1">Mulai proses pinjaman pertama Anda.</p>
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
        document.querySelectorAll('#pinjamTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    // ---- Baca denda dari localStorage (pengaturan) ----
    const DENDA_PER_HARI = parseInt(localStorage.getItem('sipus_denda_per_hari') || '10000');
    document.querySelectorAll('[data-denda-days]').forEach(el => {
        const days = parseInt(el.dataset.dendaDays);
        const total = days * DENDA_PER_HARI;
        el.textContent = 'Rp ' + total.toLocaleString('id-ID');
    });

    document.querySelectorAll('.swal-confirm-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const days = parseInt(this.dataset.lateDays || '0');
            const totalDenda = days * DENDA_PER_HARI;

            let htmlMsg;
            if (days > 0) {
                htmlMsg = `<div class="text-left text-sm space-y-2">
                    <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-3">
                        <p class="font-bold text-red-700 flex items-center gap-2"><i class="fas fa-exclamation-triangle"></i> DENDA TERDETEKSI!</p>
                        <p class="text-red-600 mt-1">Terlambat <strong>${days} hari</strong> × Rp ${DENDA_PER_HARI.toLocaleString('id-ID')} = <strong class="text-lg">Rp ${totalDenda.toLocaleString('id-ID')}</strong></p>
                    </div>
                    <p class="text-slate-600">Tagih denda tunai kepada peminjam <strong>sebelum</strong> mengkonfirmasi pengembalian.</p>
                    <p class="text-slate-500 text-xs">Stok buku akan dikembalikan +1 secara otomatis.</p>
                </div>`;
            } else {
                htmlMsg = `<div class="text-sm text-slate-600">
                    <p>Konfirmasi buku sudah dikembalikan dalam keadaan baik?</p>
                    <p class="text-xs text-slate-400 mt-2">Stok buku akan ditambah +1 ke katalog secara otomatis.</p>
                </div>`;
            }
            Swal.fire({
                title: days > 0 ? '⚠️ Ada Denda!' : 'Konfirmasi Pengembalian',
                html: htmlMsg,
                icon: days > 0 ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Konfirmasi Kembali!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Selalu kirim tarif denda_per_hari agar backend sinkron dengan localStorage
                    const inputTarif = document.createElement('input');
                    inputTarif.type = 'hidden';
                    inputTarif.name = 'denda_per_hari';
                    inputTarif.value = DENDA_PER_HARI;
                    this.appendChild(inputTarif);

                    if (days > 0) {
                        const inputHari = document.createElement('input');
                        inputHari.type = 'hidden';
                        inputHari.name = 'hari_terlambat';
                        inputHari.value = days;
                        
                        const inputDenda = document.createElement('input');
                        inputDenda.type = 'hidden';
                        inputDenda.name = 'jumlah_denda';
                        inputDenda.value = totalDenda;
                        
                        this.appendChild(inputHari);
                        this.appendChild(inputDenda);
                    }
                    this.submit(); 
                }
            });
        });
    });
</script>
</body>
</html>
