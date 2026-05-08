<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem | SIPUS Admin</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link {
            display: flex; align-items: center;
            padding: 0.6rem 1rem; border-radius: 0.5rem;
            color: #94a3b8; font-weight: 500;
            transition: background 0.2s, color 0.2s; gap: 0.6rem;
        }
        .sidebar-link:hover { background: #1e293b; color: #fff; }
        .sidebar-link.active { background: #4f46e5; color: #fff; box-shadow: 0 4px 14px 0 rgba(79,70,229,0.3); }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 99px; }

        /* ---- Theme Color Preview Swatch ---- */
        .color-swatch {
            width: 40px; height: 40px;
            border-radius: 10px;
            cursor: pointer;
            border: 3px solid transparent;
            transition: transform 0.15s, border-color 0.15s;
            flex-shrink: 0;
        }
        .color-swatch:hover { transform: scale(1.15); }
        .color-swatch.selected { border-color: #fff; outline: 3px solid #4f46e5; outline-offset: 2px; }

        /* ---- Denda Slider ---- */
        input[type=range] {
            -webkit-appearance: none; appearance: none;
            width: 100%; height: 6px;
            border-radius: 99px;
            background: #e2e8f0;
            outline: none;
        }
        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none; appearance: none;
            width: 20px; height: 20px;
            border-radius: 50%;
            background: #4f46e5;
            cursor: pointer;
            border: 3px solid #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,0.2);
            transition: background 0.2s;
        }
        input[type=range]::-webkit-slider-thumb:hover { background: #3730a3; }

        /* ---- Toggle Switch ---- */
        .toggle-switch { position: relative; display: inline-block; width: 48px; height: 26px; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider {
            position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
            background: #cbd5e1; border-radius: 26px; transition: 0.3s;
        }
        .toggle-slider:before {
            position: absolute; content: "";
            height: 20px; width: 20px; left: 3px; bottom: 3px;
            background: white; border-radius: 50%; transition: 0.3s;
        }
        input:checked + .toggle-slider { background: #4f46e5; }
        input:checked + .toggle-slider:before { transform: translateX(22px); }

        /* ---- Preview Sidebar mini ---- */
        .preview-sidebar { width: 56px; background: #0f172a; border-radius: 14px 0 0 14px; padding: 12px 8px; display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .preview-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #94a3b8; transition: background 0.2s; }
        .preview-icon.active-preview { color: #fff; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: slideIn 0.35s ease forwards; }
    </style>
                    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Dynamic Theme Config -->
    <script>
        const sipusThemeColor = localStorage.getItem('sipus_theme_color') || '#4f46e5';
        
        function mixWhite(hex, percent) {
            hex = hex.replace('#', '');
            let r = parseInt(hex.substring(0,2), 16);
            let g = parseInt(hex.substring(2,4), 16);
            let b = parseInt(hex.substring(4,6), 16);
            r = Math.round(r + (255 - r) * percent);
            g = Math.round(g + (255 - g) * percent);
            b = Math.round(b + (255 - b) * percent);
            return '#' + (1 << 24 | r << 16 | g << 8 | b).toString(16).slice(1);
        }
        function mixBlack(hex, percent) {
            hex = hex.replace('#', '');
            let r = parseInt(hex.substring(0,2), 16);
            let g = parseInt(hex.substring(2,4), 16);
            let b = parseInt(hex.substring(4,6), 16);
            r = Math.round(r * (1 - percent));
            g = Math.round(g * (1 - percent));
            b = Math.round(b * (1 - percent));
            return '#' + (1 << 24 | r << 16 | g << 8 | b).toString(16).slice(1);
        }

        // Must run AFTER tailwind cdn script
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        indigo: {
                            50: mixWhite(sipusThemeColor, 0.9),
                            100: mixWhite(sipusThemeColor, 0.8),
                            200: mixWhite(sipusThemeColor, 0.6),
                            300: mixWhite(sipusThemeColor, 0.4),
                            400: mixWhite(sipusThemeColor, 0.2),
                            500: sipusThemeColor,
                            600: sipusThemeColor,
                            700: mixBlack(sipusThemeColor, 0.15),
                            800: mixBlack(sipusThemeColor, 0.3),
                            900: mixBlack(sipusThemeColor, 0.45),
                        }
                    }
                }
            }
        };
        
        document.addEventListener('DOMContentLoaded', () => {
            let extraStyles = '';
            if (localStorage.getItem('sipus_animasi') === 'false') {
                extraStyles += ` *, *::before, *::after { transition: none !important; animation: none !important; } `;
            }
            if (localStorage.getItem('sipus_date_header') === 'false') {
                extraStyles += ` #live-date { display: none !important; } `;
            }
            
            const style = document.createElement('style');
            style.innerHTML = `
                .sidebar-link.active { background-color: ${sipusThemeColor} !important; border-color: ${sipusThemeColor} !important; box-shadow: 0 4px 14px 0 ${sipusThemeColor}50 !important; }
                ${extraStyles}
            `;
            document.head.appendChild(style);

            // Bypass Konfirmasi SweetAlert jika sipus_konfirmasi = false
            if (localStorage.getItem('sipus_konfirmasi') === 'false') {
                // Pastikan SweetAlert sudah dimuat di window
                if (window.Swal) {
                    const originalSwal = window.Swal.fire;
                    window.Swal.fire = function(options) {
                        // Jangan bypass jika peringatan denda!
                        if (options && options.title !== '⚠️ Ada Denda!' && options.showCancelButton) {
                            return Promise.resolve({ isConfirmed: true });
                        }
                        return originalSwal.apply(this, arguments);
                    };
                }
            }
        });
    </script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col z-20 shadow-2xl">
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
        <nav class="flex-1 mt-4 px-3 space-y-1 overflow-y-auto pb-4">
            <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Utama</p>
            <a href="/layout" class="sidebar-link">
                <i class="fas fa-chart-pie w-4 text-center"></i> Dashboard
            </a>
            <p class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Katalog</p>
            <a href="{{ route('kategori.index') }}" class="sidebar-link">
                <i class="fas fa-tags w-4 text-center"></i> Data Kategori
            </a>
            <a href="{{ route('buku.index') }}" class="sidebar-link">
                <i class="fas fa-book w-4 text-center"></i> Daftar Buku
            </a>
            <p class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Transaksi</p>
            <a href="{{ route('peminjaman.index') }}" class="sidebar-link">
                <i class="fas fa-book-reader w-4 text-center"></i> Data Peminjaman
            </a>
            <p class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Pengguna</p>
            <a href="{{ route('siswa.index') }}" class="sidebar-link">
                <i class="fas fa-user-graduate w-4 text-center"></i> Data Anggota
            </a>
        </nav>
        <!-- Bottom Actions -->
        <div class="px-3 pb-4 pt-3 border-t border-slate-800 flex flex-col gap-1">
            <a href="{{ route('pengaturan.index') }}" class="sidebar-link {{ request()->routeIs('pengaturan.index') ? 'active' : '' }}">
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

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Pengaturan <span class="text-indigo-600" id="headerAccent">Sistem SIPUS</span></h1>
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

            <!-- Page Title -->
            <div class="mb-6">
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Sistem</h2>
                <p class="text-slate-500 text-sm mt-1">Sesuaikan tampilan warna, aturan denda, dan preferensi sistem SIPUS.</p>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                <!-- ========================= KOLOM KIRI ========================= -->
                <div class="xl:col-span-2 space-y-6">

                    <!-- ---- Tema Warna ---- -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden animate-in">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                            <div class="w-9 h-9 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600">
                                <i class="fas fa-palette"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800">Tema Warna Antarmuka</h3>
                                <p class="text-xs text-slate-400 mt-0.5">Pilih palet warna untuk sidebar aktif dan aksen tombol.</p>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-sm font-semibold text-slate-600 mb-4">Pilih Preset Warna</p>
                            <div class="grid grid-cols-3 sm:grid-cols-6 gap-4 mb-6" id="swatchContainer">
                                <!-- Rendered by JS -->
                            </div>

                            <div class="border-t border-slate-100 pt-5">
                                <p class="text-sm font-semibold text-slate-600 mb-3">Atau Warna Kustom</p>
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <input type="color" id="customColor" value="#4f46e5"
                                               class="w-14 h-14 rounded-xl cursor-pointer border-2 border-slate-200 p-1 bg-white">
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm" id="customColorHex">#4f46e5</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Klik kotak untuk membuka color picker</p>
                                    </div>
                                    <button id="applyCustomColor"
                                            class="ml-auto px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white text-sm font-bold rounded-xl transition-colors flex items-center gap-2">
                                        <i class="fas fa-check"></i> Terapkan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ---- Aturan Denda ---- -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden animate-in" style="animation-delay:0.05s">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                            <div class="w-9 h-9 bg-rose-100 rounded-xl flex items-center justify-center text-rose-600">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800">Aturan Denda Keterlambatan</h3>
                                <p class="text-xs text-slate-400 mt-0.5">Tentukan besaran denda per hari jika buku terlambat dikembalikan.</p>
                            </div>
                        </div>
                        <div class="p-6 space-y-6">

                            <!-- Denda per hari -->
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <label class="text-sm font-bold text-slate-700">Denda Per Hari</label>
                                    <div class="flex items-center gap-2 bg-rose-50 border border-rose-200 rounded-xl px-4 py-2">
                                        <span class="text-rose-600 font-bold text-xs">Rp</span>
                                        <input type="number" id="dendaInput" value="10000" min="0" step="500"
                                               class="w-24 bg-transparent border-0 text-rose-700 font-black text-lg focus:outline-none text-center">
                                        <span class="text-rose-500 text-xs font-medium">/ hari</span>
                                    </div>
                                </div>
                                <input type="range" id="dendaSlider" min="0" max="100000" step="500" value="10000"
                                       class="w-full">
                                <div class="flex justify-between text-xs text-slate-400 mt-1">
                                    <span>Rp 0</span>
                                    <span>Rp 50.000</span>
                                    <span>Rp 100.000</span>
                                </div>
                            </div>

                            <!-- Preset Denda Cepat -->
                            <div>
                                <p class="text-sm font-semibold text-slate-600 mb-3">Preset Cepat</p>
                                <div class="flex flex-wrap gap-2">
                                    <button onclick="setDenda(2000)"  class="preset-denda px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 text-sm font-semibold transition-all">Rp 2.000</button>
                                    <button onclick="setDenda(5000)"  class="preset-denda px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 text-sm font-semibold transition-all">Rp 5.000</button>
                                    <button onclick="setDenda(10000)" class="preset-denda px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 text-sm font-semibold transition-all">Rp 10.000</button>
                                    <button onclick="setDenda(15000)" class="preset-denda px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 text-sm font-semibold transition-all">Rp 15.000</button>
                                    <button onclick="setDenda(25000)" class="preset-denda px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 text-sm font-semibold transition-all">Rp 25.000</button>
                                    <button onclick="setDenda(50000)" class="preset-denda px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 text-sm font-semibold transition-all">Rp 50.000</button>
                                </div>
                            </div>

                            <!-- Contoh Hitung -->
                            <div class="bg-slate-50 border border-dashed border-slate-200 rounded-xl p-4">
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Simulasi Kalkulasi Denda</p>
                                <div class="font-mono text-sm text-slate-700 space-y-1" id="simulasiDenda">
                                    <!-- diisi JS -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ---- Preferensi Sistem ---- -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden animate-in" style="animation-delay:0.1s">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                            <div class="w-9 h-9 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600">
                                <i class="fas fa-sliders-h"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800">Preferensi Tampilan</h3>
                                <p class="text-xs text-slate-400 mt-0.5">Atur perilaku dan elemen visual antarmuka admin.</p>
                            </div>
                        </div>
                        <div class="p-6 space-y-5">

                            <!-- Toggle: Animasi Kartu -->
                            <div class="flex items-center justify-between py-3 border-b border-slate-100">
                                <div>
                                    <p class="font-semibold text-slate-800 text-sm">Animasi Hover Kartu</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Efek naik saat kursor menyentuh stat card dashboard</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="toggleAnimasi" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <!-- Toggle: Live Date di Header -->
                            <div class="flex items-center justify-between py-3 border-b border-slate-100">
                                <div>
                                    <p class="font-semibold text-slate-800 text-sm">Tampilkan Tanggal di Header</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Menampilkan tanggal hari ini pada bagian atas semua halaman</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="toggleDate" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <!-- Toggle: Konfirmasi Hapus -->
                            <div class="flex items-center justify-between py-3 border-b border-slate-100">
                                <div>
                                    <p class="font-semibold text-slate-800 text-sm">Konfirmasi Sebelum Hapus</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Tampilkan dialog konfirmasi saat akan menghapus data</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="toggleKonfirmasi" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <!-- Batas Peminjaman -->
                            <div class="flex items-start justify-between py-3">
                                <div>
                                    <p class="font-semibold text-slate-800 text-sm">Batas Maksimal Peminjaman</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Jumlah hari maksimum buku boleh dipinjam. Berlaku saat form peminjaman baru dibuat.</p>
                                </div>
                                <div class="flex items-center gap-2 ml-4">
                                    <input type="number" id="batasPinjam" value="30" min="1" max="90"
                                           class="w-16 px-3 py-2 border border-slate-200 rounded-xl text-center text-slate-800 font-bold text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 bg-slate-50">
                                    <span class="text-slate-500 text-xs font-medium">hari</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ========================= KOLOM KANAN ========================= -->
                <div class="space-y-6">

                    <!-- ---- Live Preview ---- -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden animate-in" style="animation-delay:0.15s">
                        <div class="px-5 py-4 border-b border-slate-100">
                            <h3 class="font-bold text-slate-800 text-sm">Preview Langsung</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Tampilan miniatur setelah warna diterapkan.</p>
                        </div>
                        <div class="p-4">
                            <div class="rounded-xl overflow-hidden border border-slate-200 shadow-inner flex" style="height: 220px;">
                                <!-- Mini Sidebar -->
                                <div id="previewSidebar" class="w-14 bg-slate-900 flex flex-col items-center py-3 gap-2 flex-shrink-0">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mb-1" id="previewLogoBox" style="background:#4f46e5">
                                        <i class="fas fa-book-open text-white text-xs"></i>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs" id="previewActiveIcon" style="background:#4f46e5">
                                        <i class="fas fa-chart-pie"></i>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 text-xs">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 text-xs">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 text-xs">
                                        <i class="fas fa-cog"></i>
                                    </div>
                                </div>
                                <!-- Mini Content -->
                                <div class="flex-1 bg-slate-100 p-3 flex flex-col gap-2">
                                    <!-- Mini Header -->
                                    <div class="bg-white rounded-lg p-2 flex items-center justify-between shadow-sm">
                                        <div class="h-2 w-20 bg-slate-200 rounded"></div>
                                        <div class="w-5 h-5 rounded-full" id="previewAvatar" style="background:#e0e7ff"></div>
                                    </div>
                                    <!-- Mini Stats -->
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="bg-white rounded-lg p-2 border-t-2 shadow-sm" id="previewCard1" style="border-top-color:#4f46e5">
                                            <div class="w-4 h-4 rounded mb-1" id="previewIcon1" style="background:#e0e7ff"></div>
                                            <div class="h-2 w-8 rounded" id="previewStat1" style="background:#4f46e5"></div>
                                        </div>
                                        <div class="bg-white rounded-lg p-2 border-t-2 border-emerald-400 shadow-sm">
                                            <div class="w-4 h-4 rounded bg-emerald-100 mb-1"></div>
                                            <div class="h-2 w-8 bg-emerald-400 rounded"></div>
                                        </div>
                                    </div>
                                    <!-- Mini Table -->
                                    <div class="bg-white rounded-lg flex-1 border-t-2 shadow-sm overflow-hidden" id="previewTable" style="border-top-color:#4f46e5">
                                        <div class="h-3 bg-slate-50 border-b border-slate-100 flex items-center px-2 gap-1">
                                            <div class="h-1 w-8 bg-slate-200 rounded"></div>
                                        </div>
                                        <div class="p-2 space-y-1.5">
                                            <div class="h-1.5 bg-slate-100 rounded w-full"></div>
                                            <div class="h-1.5 bg-slate-100 rounded w-4/5"></div>
                                            <div class="h-1.5 bg-slate-100 rounded w-full"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Badge warna aktif -->
                            <div class="mt-3 flex items-center gap-2">
                                <div class="w-4 h-4 rounded-full border-2 border-white shadow" id="currentColorDot" style="background:#4f46e5"></div>
                                <p class="text-xs text-slate-500">Warna aktif: <strong id="currentColorLabel" class="text-slate-700">Indigo (Default)</strong></p>
                            </div>
                        </div>
                    </div>

                    <!-- ---- Info Denda Aktif ---- -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden animate-in" style="animation-delay:0.2s">
                        <div class="px-5 py-4 border-b border-slate-100">
                            <h3 class="font-bold text-slate-800 text-sm">Ringkasan Konfigurasi</h3>
                        </div>
                        <div class="p-5 space-y-3" id="configSummary">
                            <!-- diisi JS -->
                        </div>
                    </div>

                    <!-- ---- Simpan Pengaturan ---- -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 animate-in" style="animation-delay:0.25s">
                        <button id="btnSimpan"
                                class="w-full py-3 rounded-xl font-bold text-white text-sm transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2 shadow-lg"
                                style="background:#4f46e5; box-shadow: 0 4px 14px rgba(79,70,229,0.4)">
                            <i class="fas fa-save"></i> Simpan Semua Pengaturan
                        </button>
                        <button id="btnReset"
                                class="w-full mt-3 py-2.5 rounded-xl font-semibold text-slate-500 text-sm hover:bg-slate-100 transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-undo text-xs"></i> Reset ke Default
                        </button>
                    </div>

                    <!-- ---- Catatan ---- -->
                    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 animate-in" style="animation-delay:0.3s">
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600 flex-shrink-0 mt-0.5">
                                <i class="fas fa-lightbulb text-xs"></i>
                            </div>
                            <div>
                                <p class="font-bold text-amber-800 text-xs mb-1">Catatan Penting</p>
                                <p class="text-xs text-amber-700 leading-relaxed">
                                    Pengaturan ini disimpan di browser (localStorage). Perubahan warna dan denda akan langsung berlaku di halaman ini, dan akan dibaca oleh halaman peminjaman saat dihitung.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </main>
    </div>
</div>

<script>
// ==========================================
// KONFIGURASI PRESET WARNA
// ==========================================
const PRESETS = [
    { name: 'Indigo (Default)', hex: '#4f46e5', light: '#e0e7ff' },
    { name: 'Violet',           hex: '#7c3aed', light: '#ede9fe' },
    { name: 'Rose',             hex: '#e11d48', light: '#ffe4e6' },
    { name: 'Emerald',         hex: '#059669', light: '#d1fae5' },
    { name: 'Amber',           hex: '#d97706', light: '#fef3c7' },
    { name: 'Sky',             hex: '#0284c7', light: '#e0f2fe' },
    { name: 'Fuchsia',         hex: '#a21caf', light: '#fae8ff' },
    { name: 'Teal',            hex: '#0d9488', light: '#ccfbf1' },
    { name: 'Orange',          hex: '#ea580c', light: '#ffedd5' },
    { name: 'Cyan',            hex: '#0891b2', light: '#cffafe' },
    { name: 'Lime',            hex: '#65a30d', light: '#ecfccb' },
    { name: 'Slate',           hex: '#475569', light: '#f1f5f9' },
];

// ==========================================
// STATE
// ==========================================
let currentColor = localStorage.getItem('sipus_theme_color') || '#4f46e5';
let currentColorName = localStorage.getItem('sipus_theme_name') || 'Indigo (Default)';
let currentDenda = parseInt(localStorage.getItem('sipus_denda_per_hari') || '10000');
let batasPinjam = parseInt(localStorage.getItem('sipus_batas_pinjam') || '30');
let toggleAnimasi = localStorage.getItem('sipus_animasi') !== 'false';
let toggleDate = localStorage.getItem('sipus_date_header') !== 'false';
let toggleKonfirmasi = localStorage.getItem('sipus_konfirmasi') !== 'false';

// ==========================================
// TANGGAL
// ==========================================
const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const now = new Date();
document.getElementById('live-date').textContent =
    `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

// ==========================================
// RENDER SWATCHES
// ==========================================
function renderSwatches() {
    const container = document.getElementById('swatchContainer');
    container.innerHTML = '';
    PRESETS.forEach(preset => {
        const div = document.createElement('div');
        div.className = 'flex flex-col items-center gap-2 cursor-pointer group';
        div.innerHTML = `
            <div class="color-swatch ${preset.hex === currentColor ? 'selected' : ''}"
                 style="background:${preset.hex}"
                 data-hex="${preset.hex}" data-name="${preset.name}"
                 title="${preset.name}"></div>
            <span class="text-[10px] text-slate-500 font-medium text-center leading-tight">${preset.name.split(' ')[0]}</span>
        `;
        div.querySelector('.color-swatch').addEventListener('click', function() {
            const hex = this.dataset.hex;
            const name = this.dataset.name;
            applyTheme(hex, name);
        });
        container.appendChild(div);
    });
}

// ==========================================
// APPLY THEME
// ==========================================
function applyTheme(hex, name) {
    currentColor = hex;
    currentColorName = name;
    const light = PRESETS.find(p => p.hex === hex)?.light || hex + '22';

    // Update preview
    document.getElementById('previewLogoBox').style.background = hex;
    document.getElementById('previewActiveIcon').style.background = hex;
    document.getElementById('previewCard1').style.borderTopColor = hex;
    document.getElementById('previewIcon1').style.background = light;
    document.getElementById('previewStat1').style.background = hex;
    document.getElementById('previewTable').style.borderTopColor = hex;
    document.getElementById('previewAvatar').style.background = light;
    document.getElementById('currentColorDot').style.background = hex;
    document.getElementById('currentColorLabel').textContent = name;

    // Update save button color
    document.getElementById('btnSimpan').style.background = hex;
    document.getElementById('btnSimpan').style.boxShadow = `0 4px 14px ${hex}66`;

    // Custom color picker sync
    document.getElementById('customColor').value = hex;
    document.getElementById('customColorHex').textContent = hex;

    // Re-render swatches
    renderSwatches();
    updateSummary();
}

// ==========================================
// DENDA
// ==========================================
function setDenda(val) {
    val = Math.min(100000, Math.max(0, val));
    currentDenda = val;
    document.getElementById('dendaInput').value = val;
    document.getElementById('dendaSlider').value = val;
    updateSimulasi();
    updateSummary();
    highlightPresetDenda(val);
}

function highlightPresetDenda(val) {
    document.querySelectorAll('.preset-denda').forEach(btn => {
        const btnVal = parseInt(btn.getAttribute('onclick').match(/\d+/)[0]);
        if (btnVal === val) {
            btn.classList.add('border-rose-400', 'bg-rose-50', 'text-rose-700');
            btn.classList.remove('border-slate-200', 'text-slate-600');
        } else {
            btn.classList.remove('border-rose-400', 'bg-rose-50', 'text-rose-700');
            btn.classList.add('border-slate-200', 'text-slate-600');
        }
    });
}

function updateSimulasi() {
    const denda = currentDenda;
    const container = document.getElementById('simulasiDenda');
    const rows = [
        { days: 1, label: '1 hari telat' },
        { days: 3, label: '3 hari telat' },
        { days: 7, label: '7 hari telat' },
        { days: 14, label: '14 hari telat' },
    ];
    container.innerHTML = rows.map(r => `
        <div class="flex justify-between items-center">
            <span class="text-slate-500">${r.label}</span>
            <span class="font-bold text-slate-800">${r.days} × Rp ${denda.toLocaleString('id-ID')} = <span class="text-rose-600">Rp ${(r.days * denda).toLocaleString('id-ID')}</span></span>
        </div>
    `).join('');
}

// ==========================================
// RINGKASAN KONFIGURASI
// ==========================================
function updateSummary() {
    const container = document.getElementById('configSummary');
    const items = [
        { icon: 'fa-palette', label: 'Tema Warna', value: currentColorName, color: currentColor },
        { icon: 'fa-money-bill-wave', label: 'Denda Per Hari', value: 'Rp ' + currentDenda.toLocaleString('id-ID'), color: '#e11d48' },
        { icon: 'fa-clock', label: 'Batas Pinjam', value: (document.getElementById('batasPinjam')?.value || batasPinjam) + ' hari', color: '#0284c7' },
        { icon: 'fa-magic', label: 'Animasi', value: document.getElementById('toggleAnimasi')?.checked ? 'Aktif' : 'Nonaktif', color: '#7c3aed' },
    ];
    container.innerHTML = items.map(item => `
        <div class="flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 text-white text-xs"
                 style="background:${item.color}">
                <i class="fas ${item.icon}"></i>
            </div>
            <div class="flex-1 flex items-center justify-between">
                <span class="text-xs text-slate-500">${item.label}</span>
                <span class="text-xs font-bold text-slate-800">${item.value}</span>
            </div>
        </div>
    `).join('');
}

// ==========================================
// INIT
// ==========================================
renderSwatches();
applyTheme(currentColor, currentColorName);
setDenda(currentDenda);

// Sync toggles from storage
document.getElementById('toggleAnimasi').checked = toggleAnimasi;
document.getElementById('toggleDate').checked = toggleDate;
document.getElementById('toggleKonfirmasi').checked = toggleKonfirmasi;
document.getElementById('batasPinjam').value = batasPinjam;

updateSummary();

// ==========================================
// EVENT LISTENERS
// ==========================================

// Slider Denda
document.getElementById('dendaSlider').addEventListener('input', function() {
    setDenda(parseInt(this.value));
});

// Input Denda Manual
document.getElementById('dendaInput').addEventListener('input', function() {
    setDenda(parseInt(this.value) || 0);
});

// Custom Color Picker
document.getElementById('customColor').addEventListener('input', function() {
    document.getElementById('customColorHex').textContent = this.value;
});

document.getElementById('applyCustomColor').addEventListener('click', function() {
    const hex = document.getElementById('customColor').value;
    const existing = PRESETS.find(p => p.hex.toLowerCase() === hex.toLowerCase());
    applyTheme(hex, existing ? existing.name : 'Kustom');
});

// Batas Pinjam
document.getElementById('batasPinjam').addEventListener('input', function() {
    batasPinjam = parseInt(this.value) || 30;
    updateSummary();
});

// Toggles
['toggleAnimasi','toggleDate','toggleKonfirmasi'].forEach(id => {
    document.getElementById(id).addEventListener('change', updateSummary);
});

// ==========================================
// SIMPAN
// ==========================================
document.getElementById('btnSimpan').addEventListener('click', function() {
    // Simpan ke localStorage
    localStorage.setItem('sipus_theme_color', currentColor);
    localStorage.setItem('sipus_theme_name', currentColorName);
    localStorage.setItem('sipus_denda_per_hari', currentDenda);
    
    // Simpan batas pinjam ke localStorage dan Session Cookie agar PHP bisa membacanya
    const limitHari = document.getElementById('batasPinjam').value;
    localStorage.setItem('sipus_batas_pinjam', limitHari);
    document.cookie = "sipus_batas_pinjam=" + limitHari + "; path=/;";
    
    localStorage.setItem('sipus_animasi', document.getElementById('toggleAnimasi').checked);
    localStorage.setItem('sipus_date_header', document.getElementById('toggleDate').checked);
    localStorage.setItem('sipus_konfirmasi', document.getElementById('toggleKonfirmasi').checked);

    Swal.fire({
        icon: 'success',
        title: 'Pengaturan Tersimpan!',
        html: `<div class="text-sm text-slate-600">
                 <div class="flex items-center justify-center gap-2 mb-2">
                     <div class="w-4 h-4 rounded-full" style="background:${currentColor}"></div>
                     <span>Tema: <strong>${currentColorName}</strong></span>
                 </div>
                 <div>Denda: <strong>Rp ${currentDenda.toLocaleString('id-ID')} / hari</strong></div>
               </div>`,
        confirmButtonColor: currentColor,
        timer: 2500,
        showConfirmButton: false,
    });
});

// ==========================================
// RESET
// ==========================================
document.getElementById('btnReset').addEventListener('click', function() {
    Swal.fire({
        title: 'Reset Pengaturan?',
        text: 'Semua pengaturan akan dikembalikan ke nilai awal.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Reset!',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            localStorage.removeItem('sipus_theme_color');
            localStorage.removeItem('sipus_theme_name');
            localStorage.removeItem('sipus_denda_per_hari');
            localStorage.removeItem('sipus_batas_pinjam');
            localStorage.removeItem('sipus_animasi');
            localStorage.removeItem('sipus_date_header');
            localStorage.removeItem('sipus_konfirmasi');
            location.reload();
        }
    });
});
</script>
</body>
</html>
