<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Dashboard | SIPUS Admin" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stat-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .stat-card:hover { transform: translateY(-4px); }
        .quick-action:hover .quick-icon { transform: scale(1.15) rotate(-5deg); transition: transform 0.25s ease; }
        .quick-icon { transition: transform 0.25s ease; }
        @keyframes count-up { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-count { animation: count-up 0.5s ease forwards; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="dashboard" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Selamat Datang kembali, <span class="text-indigo-600">Administrator</span> 👋</h1>
                <p class="text-xs text-slate-400 mt-0.5" id="live-date">Memuat tanggal...</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:flex items-center gap-1.5 text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100 px-3 py-1.5 rounded-full">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                    Sistem Online
                </span>
                <div class="w-9 h-9 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-black text-sm">
                    A
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-slate-100">

            <!-- Page Title -->
            <div class="mb-6">
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Dashboard Ringkasan</h2>
                <p class="text-slate-500 text-sm mt-1">Pantau kondisi koleksi dan aktivitas perpustakaan secara real-time.</p>
            </div>

            <!-- ---- STAT CARDS ---- -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                <!-- Total Koleksi -->
                <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-200 relative overflow-hidden">
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-slate-100 rounded-full opacity-60"></div>
                    <div class="relative">
                        <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600 mb-3">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Koleksi</p>
                        <h3 class="text-3xl font-black text-slate-900 animate-count" id="statTotal">{{ number_format($total) }}</h3>
                        <p class="text-xs text-slate-400 mt-1">buku terdaftar di sistem</p>
                    </div>
                </div>

                <!-- Buku Ready -->
                <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-200 relative overflow-hidden border-t-4 border-t-emerald-500">
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-emerald-50 rounded-full opacity-80"></div>
                    <div class="relative">
                        <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 mb-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider mb-1">Buku Tersedia</p>
                        <h3 class="text-3xl font-black text-emerald-600 animate-count" id="statReady">{{ number_format($ready) }}</h3>
                        <p class="text-xs text-slate-400 mt-1">siap dipinjam di rak</p>
                    </div>
                </div>

                <!-- Dipinjam -->
                <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-200 relative overflow-hidden border-t-4 border-t-orange-400">
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-orange-50 rounded-full opacity-80"></div>
                    <div class="relative">
                        <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center text-orange-500 mb-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <p class="text-xs font-semibold text-orange-500 uppercase tracking-wider mb-1">Sedang Dipinjam</p>
                        <h3 class="text-3xl font-black text-orange-500 animate-count" id="statBorrowed">{{ number_format($dipinjam) }}</h3>
                        <p class="text-xs text-slate-400 mt-1">buku sedang keluar</p>
                    </div>
                </div>

                <!-- Anggota -->
                <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-200 relative overflow-hidden border-t-4 border-t-indigo-500">
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-indigo-50 rounded-full opacity-80"></div>
                    <div class="relative">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 mb-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-1">Total Anggota</p>
                        <h3 class="text-3xl font-black text-indigo-600">{{ number_format($peminjam) }}</h3>
                        <p class="text-xs text-slate-400 mt-1">siswa terdaftar aktif</p>
                    </div>
                </div>

            </div>

            <!-- ---- CHART + QUICK ACTIONS ---- -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                <!-- Donut Chart -->
                <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col">
                    <h3 class="font-bold text-slate-800 text-sm mb-1">Distribusi Koleksi</h3>
                    <p class="text-xs text-slate-400 mb-6">Rasio ketersediaan vs peminjaman</p>
                    <div class="flex-1 flex items-center justify-center">
                        <div class="relative w-52 h-52">
                            <canvas id="inventoryChart"></canvas>
                            <!-- Center Label -->
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-3xl font-black text-slate-800" id="centerPercent">-</span>
                                <span class="text-xs text-slate-500 font-medium">Tersedia</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <div class="flex items-center gap-2 bg-emerald-50 rounded-xl px-3 py-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 flex-shrink-0"></span>
                            <div>
                                <p class="text-[10px] text-slate-500 font-medium">Ready</p>
                                <p class="text-sm font-black text-emerald-600">{{ $ready }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 bg-orange-50 rounded-xl px-3 py-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-orange-400 flex-shrink-0"></span>
                            <div>
                                <p class="text-[10px] text-slate-500 font-medium">Dipinjam</p>
                                <p class="text-sm font-black text-orange-500">{{ $dipinjam }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h3 class="font-bold text-slate-800 text-sm mb-1">Akses Cepat</h3>
                    <p class="text-xs text-slate-400 mb-5">Navigasi langsung ke modul yang kamu butuhkan.</p>

                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('kategori.add') }}" class="quick-action group flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-purple-300 hover:bg-purple-50 transition-all duration-200">
                            <div class="quick-icon w-11 h-11 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-lg flex-shrink-0">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Tambah Kategori</p>
                                <p class="text-xs text-slate-400">Klasifikasi koleksi baru</p>
                            </div>
                        </a>

                        <a href="{{ route('buku.add') }}" class="quick-action group flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50 transition-all duration-200">
                            <div class="quick-icon w-11 h-11 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-lg flex-shrink-0">
                                <i class="fas fa-book-medical"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Tambah Buku</p>
                                <p class="text-xs text-slate-400">Daftarkan koleksi baru</p>
                            </div>
                        </a>

                        <a href="{{ route('peminjaman.add') }}" class="quick-action group flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-orange-300 hover:bg-orange-50 transition-all duration-200">
                            <div class="quick-icon w-11 h-11 bg-orange-100 text-orange-500 rounded-xl flex items-center justify-center text-lg flex-shrink-0">
                                <i class="fas fa-hand-holding-heart"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Catat Peminjaman</p>
                                <p class="text-xs text-slate-400">Rekam transaksi baru</p>
                            </div>
                        </a>

                        <a href="{{ route('siswa.add') }}" class="quick-action group flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50 transition-all duration-200">
                            <div class="quick-icon w-11 h-11 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center text-lg flex-shrink-0">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Tambah Anggota</p>
                                <p class="text-xs text-slate-400">Daftarkan siswa baru</p>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

            <!-- ---- INFO RUMUS / LOGIKA ---- -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 flex-shrink-0 mt-0.5">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800 mb-1">Logika Perhitungan Sistem</h3>
                        <p class="text-sm text-slate-500 mb-4">Data statistik di atas dihitung secara otomatis berdasarkan kondisi database saat ini.</p>
                        <div class="bg-slate-50 border border-dashed border-slate-200 rounded-xl p-4 font-mono text-sm leading-relaxed">
                            <span class="text-emerald-600 font-semibold">Buku Ready ({{ number_format($ready) }})</span>
                            <span class="text-slate-500"> + </span>
                            <span class="text-orange-500 font-semibold">Buku Dipinjam ({{ number_format($dipinjam) }})</span>
                            <span class="text-slate-500"> = </span>
                            <span class="font-black text-slate-900 underline decoration-dotted">{{ number_format($total) }} Total Koleksi</span>
                        </div>
                    </div>
                    <a href="{{ route('peminjaman.index') }}"
                       class="hidden sm:inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg transition-colors whitespace-nowrap self-start">
                        <i class="fas fa-eye"></i> Lihat Semua
                    </a>
                </div>
            </div>

        </main>
    </div>
</div>

<script>
    // ---- Tanggal live ----
    const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const now = new Date();
    document.getElementById('live-date').textContent =
        `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

    // ---- Data dari DB ----
    const ready    = {{ $ready }};
    const dipinjam = {{ $dipinjam }};
    const total    = ready + dipinjam;

    // ---- Persentase di tengah chart ----
    const pct = total > 0 ? Math.round((ready / total) * 100) : 0;
    document.getElementById('centerPercent').textContent = pct + '%';

    // ---- Donut Chart ----
    const ctx = document.getElementById('inventoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Buku Ready', 'Buku Dipinjam'],
            datasets: [{
                data: [ready, dipinjam],
                backgroundColor: ['#10b981', '#fb923c'],
                borderWidth: 0,
                hoverOffset: 8,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const pct = total > 0 ? Math.round((ctx.raw / total) * 100) : 0;
                            return `${ctx.label}: ${ctx.raw} (${pct}%)`;
                        }
                    }
                }
            }
        }
    });
</script>

</body>
</html>