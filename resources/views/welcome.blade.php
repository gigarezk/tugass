<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUS - Sistem Informasi Perpustakaan Modern</title>
    <meta name="description" content="Platform manajemen perpustakaan modern, cepat, dan intuitif. Kelola sirkulasi buku, anggota, dan transaksi dengan mudah.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; margin: 0; }

        /* ── Navbar ── */
        .glass-nav {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.4);
        }

        /* ── Glass Card ── */
        .glass-card {
            background: rgba(255,255,255,0.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.55);
            box-shadow: 0 8px 32px rgba(79,70,229,0.06);
        }

        /* ── Hero animated blobs ── */
        .blob-1 { animation: bfloat 14s ease-in-out infinite alternate; will-change: transform; }
        .blob-2 { animation: bfloat-r 18s ease-in-out infinite alternate; will-change: transform; }
        .blob-3 { animation: bfloat 20s ease-in-out infinite alternate; will-change: transform; }
        @keyframes bfloat {
            0%   { transform: translate(0,0) scale(1); }
            50%  { transform: translate(40px,-40px) scale(1.1); }
            100% { transform: translate(-25px,35px) scale(0.92); }
        }
        @keyframes bfloat-r {
            0%   { transform: translate(0,0) scale(1); }
            50%  { transform: translate(-50px,-30px) scale(1.12); }
            100% { transform: translate(35px,-50px) scale(0.88); }
        }

        /* ── Gradient text ── */
        .text-gradient {
            background: linear-gradient(135deg,#4F46E5,#9333EA);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ════════════════════════════════════════
           KOLEKSI BUKU — DARK CINEMATIC SECTION
        ════════════════════════════════════════ */
        .books-section {
            background: linear-gradient(170deg, #0d0820 0%, #160d35 30%, #0c1830 65%, #050d1f 100%);
            position: relative;
            overflow: hidden;
        }

        /* Nebula radial glows */
        .books-section::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse 70% 50% at 15% 40%,  rgba(99,102,241,0.22)  0%, transparent 65%),
                radial-gradient(ellipse 55% 55% at 85% 15%,  rgba(168,85,247,0.18)  0%, transparent 60%),
                radial-gradient(ellipse 45% 65% at 55% 80%,  rgba(14,165,233,0.10)  0%, transparent 65%),
                radial-gradient(ellipse 40% 40% at 70% 55%,  rgba(236,72,153,0.08)  0%, transparent 60%);
            pointer-events: none;
        }

        /* Star field */
        .books-section::after {
            content: '';
            position: absolute; inset: 0;
            background-image:
                radial-gradient(1.5px 1.5px at  8% 12%, rgba(255,255,255,0.55) 0%, transparent 100%),
                radial-gradient(1px   1px   at 22% 68%, rgba(255,255,255,0.35) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 38%  8%, rgba(255,255,255,0.50) 0%, transparent 100%),
                radial-gradient(1px   1px   at 55% 80%, rgba(255,255,255,0.30) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 72% 28%, rgba(255,255,255,0.45) 0%, transparent 100%),
                radial-gradient(1px   1px   at 88% 58%, rgba(255,255,255,0.25) 0%, transparent 100%),
                radial-gradient(1px   1px   at 12% 90%, rgba(255,255,255,0.30) 0%, transparent 100%),
                radial-gradient(1px   1px   at 93% 15%, rgba(255,255,255,0.40) 0%, transparent 100%),
                radial-gradient(1px   1px   at 47% 45%, rgba(255,255,255,0.20) 0%, transparent 100%);
            pointer-events: none;
        }

        /* Badge glow */
        .badge-glow {
            box-shadow: 0 0 16px rgba(99,102,241,0.45), 0 0 40px rgba(99,102,241,0.18);
        }

        /* ── 3D Book ── */
        .book-3d-wrapper {
            perspective: 800px;
            cursor: default;
        }
        .book-3d {
            position: relative;
            transform-style: preserve-3d;
            transform: rotateY(-20deg) rotateX(3deg);
            transition: transform 0.5s cubic-bezier(.22,.68,0,1.2), filter 0.5s ease;
            filter: drop-shadow(0 18px 36px rgba(0,0,0,0.7));
        }
        .book-3d-wrapper:hover .book-3d {
            transform: rotateY(0deg) rotateX(0deg) scale(1.07);
            filter: drop-shadow(0 28px 56px rgba(99,102,241,0.55));
        }

        /* Book front face */
        .book-front {
            position: relative;
            width: 100%;
            aspect-ratio: 2/3;
            border-radius: 3px 10px 10px 3px;
            overflow: hidden;
        }
        .book-front img {
            width: 100%; height: 100%;
            object-fit: cover; display: block;
        }

        /* Colorful placeholder covers */
        .book-placeholder {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 0.5rem; padding: 1rem;
            text-align: center;
        }
        .book-placeholder .ph-icon {
            font-size: 1.8rem; opacity: 0.7; margin-bottom: 0.25rem;
        }
        .book-placeholder .ph-title {
            font-size: 0.6rem; font-weight: 700;
            color: rgba(255,255,255,0.85); line-height: 1.3;
            overflow: hidden; display: -webkit-box;
            -webkit-line-clamp: 3; -webkit-box-orient: vertical;
        }
        .book-placeholder .ph-author {
            font-size: 0.52rem; color: rgba(255,255,255,0.55);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%;
        }

        /* Book spine */
        .book-spine {
            position: absolute;
            top: 2%; left: -10px; width: 10px; height: 96%;
            border-radius: 3px 0 0 3px;
            transform: rotateY(-90deg) translateZ(5px);
            transform-origin: right center;
        }

        /* Gloss overlay */
        .book-gloss {
            position: absolute; inset: 0;
            background: linear-gradient(135deg,
                rgba(255,255,255,0.22) 0%,
                rgba(255,255,255,0.06) 35%,
                transparent 55%);
            border-radius: 3px 10px 10px 3px;
            pointer-events: none;
        }

        /* Book meta below */
        .book-meta { margin-top: 0.9rem; text-align: center; }
        .book-meta-title {
            font-size: 0.78rem; font-weight: 700; color: #e2e8f0;
            line-height: 1.35; overflow: hidden; display: -webkit-box;
            -webkit-line-clamp: 2; -webkit-box-orient: vertical;
        }
        .book-meta-author {
            font-size: 0.67rem; color: #94a3b8; margin-top: 3px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .book-meta-badge {
            display: inline-block; margin-top: 5px;
            font-size: 0.59rem; font-weight: 700; letter-spacing: 0.04em;
            padding: 2px 9px; border-radius: 99px;
            background: rgba(99,102,241,0.22); color: #a5b4fc;
            border: 1px solid rgba(99,102,241,0.3);
        }
        .book-stok-badge {
            display: inline-flex; align-items: center; gap: 3px;
            margin-top: 4px; font-size: 0.58rem; font-weight: 700;
            padding: 2px 8px; border-radius: 99px;
            background: rgba(16,185,129,0.18); color: #6ee7b7;
            border: 1px solid rgba(16,185,129,0.28);
        }

        /* Books grid */
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 2.5rem 2rem;
        }
        @media (max-width: 640px) {
            .books-grid {
                display: flex; overflow-x: auto; gap: 1.25rem;
                padding-bottom: 1rem; scroll-snap-type: x mandatory;
                -ms-overflow-style: none; scrollbar-width: none;
            }
            .books-grid::-webkit-scrollbar { display: none; }
            .book-3d-wrapper { flex: 0 0 130px; scroll-snap-align: start; }
        }

        /* ── Gradient divider between sections ── */
        .section-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, rgba(99,102,241,0.5) 30%, rgba(168,85,247,0.5) 70%, transparent 100%);
        }

        /* ── Feature cards section ── */
        .features-section {
            background: linear-gradient(180deg, #f8f7ff 0%, #ffffff 100%);
        }

        /* ── Placeholder color palettes ── */
        .ph-c1 { background: linear-gradient(145deg, #7c3aed 0%, #a855f7 50%, #6d28d9 100%); }
        .ph-c2 { background: linear-gradient(145deg, #1d4ed8 0%, #3b82f6 50%, #1e40af 100%); }
        .ph-c3 { background: linear-gradient(145deg, #065f46 0%, #10b981 50%, #047857 100%); }
        .ph-c4 { background: linear-gradient(145deg, #92400e 0%, #f59e0b 50%, #b45309 100%); }
        .ph-c5 { background: linear-gradient(145deg, #0e7490 0%, #06b6d4 50%, #0369a1 100%); }
        .ph-c6 { background: linear-gradient(145deg, #be123c 0%, #f43f5e 50%, #9f1239 100%); }
        .ph-c7 { background: linear-gradient(145deg, #0f4c75 0%, #1b6ca8 50%, #163f60 100%); }
        .ph-c8 { background: linear-gradient(145deg, #4a1d96 0%, #8b5cf6 50%, #5b21b6 100%); }

        .ph-spine-c1 { background: linear-gradient(180deg, #5b21b6, #7c3aed, #4c1d95); }
        .ph-spine-c2 { background: linear-gradient(180deg, #1e3a8a, #2563eb, #1e40af); }
        .ph-spine-c3 { background: linear-gradient(180deg, #064e3b, #059669, #065f46); }
        .ph-spine-c4 { background: linear-gradient(180deg, #78350f, #d97706, #92400e); }
        .ph-spine-c5 { background: linear-gradient(180deg, #164e63, #0891b2, #155e75); }
        .ph-spine-c6 { background: linear-gradient(180deg, #881337, #e11d48, #9f1239); }
        .ph-spine-c7 { background: linear-gradient(180deg, #0c2a3f, #1565c0, #0d3b5e); }
        .ph-spine-c8 { background: linear-gradient(180deg, #3b0764, #7c3aed, #4c1d96); }

        /* CTA Button */
        .cta-btn {
            display: inline-flex; align-items: center; gap: 0.75rem;
            padding: 1rem 2rem; border-radius: 1rem; font-weight: 700;
            font-size: 0.9rem; color: #fff; position: relative; overflow: hidden;
            border: 1px solid rgba(99,102,241,0.5);
            background: linear-gradient(135deg, rgba(99,102,241,0.3), rgba(168,85,247,0.3));
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            box-shadow: 0 0 0 0 rgba(99,102,241,0);
        }
        .cta-btn:hover {
            border-color: rgba(99,102,241,0.8);
            background: linear-gradient(135deg, rgba(99,102,241,0.5), rgba(168,85,247,0.5));
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(99,102,241,0.4);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden selection:bg-purple-200 selection:text-purple-900">

    <!-- ══════════ ANIMATED BACKGROUND BLOBS ══════════ -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-purple-300 rounded-full mix-blend-multiply filter blur-[70px] opacity-35 blob-1"></div>
        <div class="absolute top-1/4 -right-32 w-[600px] h-[600px] bg-indigo-300 rounded-full mix-blend-multiply filter blur-[80px] opacity-40 blob-2"></div>
        <div class="absolute -bottom-40 left-1/4 w-[700px] h-[700px] bg-sky-200 rounded-full mix-blend-multiply filter blur-[90px] opacity-25 blob-3"></div>
    </div>

    <!-- ══════════ NAVBAR ══════════ -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-500/30">
                        <i class="fas fa-book-open text-lg"></i>
                    </div>
                    <span class="font-black text-2xl tracking-tight text-slate-800">SIPUS<span class="text-indigo-600">.</span></span>
                </div>
                <!-- Nav links -->
                <div class="hidden md:flex items-center gap-8 font-semibold text-sm">
                    <a href="#fitur" class="text-slate-500 hover:text-indigo-600 transition-colors">Fitur Unggulan</a>
                    <a href="#koleksi" class="text-slate-500 hover:text-indigo-600 transition-colors">Koleksi Buku</a>
                    <div class="h-5 w-px bg-slate-200"></div>
                    @auth
                    <div class="flex items-center gap-3">
                        <a href="/layout" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition-colors shadow-md shadow-indigo-500/25">
                            Dashboard <i class="fas fa-arrow-right ml-1 text-xs"></i>
                        </a>
                        <form action="{{ route('auth.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl border border-red-200 text-red-600 font-bold hover:bg-red-50 transition-colors flex items-center gap-2">
                                <i class="fas fa-sign-out-alt text-xs"></i> Logout
                            </button>
                        </form>
                    </div>
                    @endauth
                </div>
                <!-- Mobile menu icon -->
                <div class="md:hidden">
                    <button class="text-slate-600"><i class="fas fa-bars text-xl"></i></button>
                </div>
            </div>
        </div>
    </nav>

    <!-- ══════════ HERO SECTION ══════════ -->
    <main class="relative z-10 pt-36 pb-24 lg:pt-52 lg:pb-32 px-6 lg:px- max-w-7xl mx-auto">
        <div class="text-center max-w-4xl mx-auto">

            <!-- Eyebrow badge -->
            <span class="inline-flex items-center gap-2 bg-indigo-50 text-indigo-600 font-bold text-xs tracking-widest uppercase px-4 py-2 rounded-full border border-indigo-100 mb-6 shadow-sm">
                <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full animate-pulse"></span>
                Sistem Informasi Perpustakaan
            </span>

            <h1 class="text-5xl md:text-7xl font-black tracking-tight mb-6 leading-[1.08]">
                Transformasi Digital<br class="hidden md:block">
                Untuk <span class="text-gradient">Perpustakaan Anda</span>
            </h1>

            <p class="text-lg md:text-xl text-slate-500 mb-10 max-w-2xl mx-auto leading-relaxed">
                Platform manajemen perpustakaan modern, cepat, dan intuitif. Kelola sirkulasi buku, riwayat transaksi, hingga keanggotaan kini semudah membalikkan telapak tangan.
            </p>

            @auth
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="/layout" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold text-lg hover:shadow-2xl hover:shadow-indigo-500/30 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    Masuk ke Dashboard <i class="fas fa-arrow-right text-sm"></i>
                </a>
                <a href="#koleksi" class="px-8 py-4 rounded-2xl glass-card text-slate-700 font-bold text-lg hover:bg-white/90 transition-all flex items-center justify-center gap-2">
                    Lihat Koleksi <i class="fas fa-books text-slate-400"></i>
                </a>
            </div>
            {{-- Logout Button for Hero --}}
            <div class="mt-6">
                <form action="{{ route('auth.logout') }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 text-red-500 font-bold hover:text-red-600 transition-colors py-2 px-4 rounded-xl hover:bg-red-50">
                        <i class="fas fa-power-off"></i> Akhiri Sesi & Keluar
                    </button>
                </form>
            </div>
            @else
            <form action="{{ route('auth.login') }}" method="POST" class="max-w-md mx-auto glass-card p-7 md:p-8 rounded-3xl mt-4 shadow-2xl border-t-2 border-t-indigo-200">
                @csrf
                <p class="text-sm font-bold text-slate-500 mb-5 text-left tracking-wide uppercase">Masuk sebagai Pustakawan</p>
                <div class="mb-4 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400"><i class="fas fa-user-shield"></i></div>
                    <input type="text" name="username" placeholder="Username (misal: admin)" class="w-full bg-white/70 border border-white/60 rounded-xl py-3.5 pl-11 pr-4 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition-all font-medium" required>
                </div>
                <div class="mb-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400"><i class="fas fa-lock"></i></div>
                    <input type="password" name="password" placeholder="Kata Sandi" class="w-full bg-white/70 border border-white/60 rounded-xl py-3.5 pl-11 pr-4 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition-all font-medium" required>
                </div>
                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold text-lg hover:shadow-xl hover:shadow-purple-500/40 transition-all transform hover:-translate-y-0.5 flex justify-center items-center gap-2">
                    Otentikasi & Masuk <i class="fas fa-sign-in-alt"></i>
                </button>
            </form>
            @endauth
        </div>
    </main>

    <!-- ══════════ FEATURES SECTION ══════════ -->
    <section id="fitur" class="features-section py-24 relative z-10 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="text-center mb-14">
                <p class="text-indigo-600 font-bold tracking-widest uppercase text-xs mb-3">Kenapa Memilih Kami?</p>
                <h2 class="text-3xl md:text-4xl font-black text-slate-900">Arsitektur Siap Pakai<span class="text-indigo-600">.</span></h2>
                <p class="text-slate-500 mt-3 max-w-xl mx-auto text-sm">Dirancang untuk memenuhi kebutuhan perpustakaan modern dari skala kecil hingga besar.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-7">
                <!-- Feature 1 -->
                <div class="glass-card bg-white/70 p-8 rounded-3xl hover:-translate-y-2 transition-transform duration-300 group">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover:bg-emerald-100 transition-colors">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Katalog Presisi</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Pencatatan real-time yang menjamin ketersediaan fisik buku Anda terkalkulasi dengan sempurna di sistem.</p>
                </div>
                <!-- Feature 2 -->
                <div class="glass-card bg-white/70 p-8 rounded-3xl hover:-translate-y-2 transition-transform duration-300 group border-indigo-50">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-500 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover:bg-indigo-100 transition-colors">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Sirkulasi Super Cepat</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Pinjam dan kembalikan buku hanya dengan satu klik! UI intuitif yang menghindarkan Anda dari menu yang berlapis.</p>
                </div>
                <!-- Feature 3 -->
                <div class="glass-card bg-white/70 p-8 rounded-3xl hover:-translate-y-2 transition-transform duration-300 group">
                    <div class="w-14 h-14 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover:bg-purple-100 transition-colors">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Validasi Data Ganda</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Pengelolaan anggota yang pintar menangkal risiko data duplikat dan relasi antar tabel secara otomatis.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════ DIVIDER ══════════ -->
    <div class="section-divider"></div>

    <!-- ══════════ KOLEKSI BUKU SECTION ══════════ -->
    <section id="koleksi" class="books-section py-28 relative z-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">

            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="badge-glow inline-flex items-center gap-2 bg-indigo-600/20 text-indigo-300 font-bold tracking-widest uppercase text-xs px-5 py-2.5 rounded-full border border-indigo-500/30 mb-6">
                    <i class="fas fa-book-open"></i> Koleksi Perpustakaan
                </span>
                <h2 class="text-4xl md:text-5xl font-black mt-2 leading-tight">
                    <span class="text-white">Temukan Buku </span>
                    <span style="background: linear-gradient(135deg, #818cf8 0%, #c084fc 60%, #f472b6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Favoritmu</span>
                </h2>
                <p class="text-slate-400 mt-4 max-w-lg mx-auto text-sm md:text-base leading-relaxed">
                    Jelajahi koleksi buku terbaru yang tersedia. Semua koleksi dapat dipinjam langsung oleh anggota perpustakaan kapan saja.
                </p>
                <!-- Animated pulse line -->
                <div class="flex items-center justify-center gap-3 mt-8">
                    <div class="h-px w-20 bg-gradient-to-r from-transparent to-indigo-500/70"></div>
                    <div class="flex gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse" style="animation-delay:0s"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500 animate-pulse" style="animation-delay:0.2s"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-pink-500 animate-pulse" style="animation-delay:0.4s"></span>
                    </div>
                    <div class="h-px w-20 bg-gradient-to-l from-transparent to-indigo-500/70"></div>
                </div>
            </div>

            @php
                $placeholders = [
                    ['title'=>'Misteri Perpustakaan Kuno','author'=>'Andi Pratama','icon'=>'fas fa-scroll','c'=>'ph-c6','sc'=>'ph-spine-c6'],
                    ['title'=>'Filosofi Coding','author'=>'Budi Santoso','icon'=>'fas fa-code','c'=>'ph-c2','sc'=>'ph-spine-c2'],
                    ['title'=>'Sejarah Indonesia','author'=>'Siti Rahayu','icon'=>'fas fa-landmark','c'=>'ph-c3','sc'=>'ph-spine-c3'],
                    ['title'=>'Laskar Pelangi','author'=>'Andrea Hirata','icon'=>'fas fa-star','c'=>'ph-c4','sc'=>'ph-spine-c4'],
                    ['title'=>'Bumi Manusia','author'=>'Pramoedya A.T.','icon'=>'fas fa-globe-asia','c'=>'ph-c5','sc'=>'ph-spine-c5'],
                    ['title'=>'Sang Pemimpi','author'=>'Andrea Hirata','icon'=>'fas fa-moon','c'=>'ph-c1','sc'=>'ph-spine-c1'],
                    ['title'=>'Negeri 5 Menara','author'=>'Ahmad Fuadi','icon'=>'fas fa-mosque','c'=>'ph-c7','sc'=>'ph-spine-c7'],
                    ['title'=>'Saman','author'=>'Ayu Utami','icon'=>'fas fa-feather-alt','c'=>'ph-c8','sc'=>'ph-spine-c8'],
                ];
                $colorClasses = ['ph-c1','ph-c2','ph-c3','ph-c4','ph-c5','ph-c6','ph-c7','ph-c8'];
                $spineClasses = ['ph-spine-c1','ph-spine-c2','ph-spine-c3','ph-spine-c4','ph-spine-c5','ph-spine-c6','ph-spine-c7','ph-spine-c8'];
                $icons = ['fas fa-book','fas fa-scroll','fas fa-code','fas fa-landmark','fas fa-star','fas fa-globe-asia','fas fa-moon','fas fa-feather-alt'];
            @endphp

            <!-- Books Grid -->
            <div class="books-grid">
                @if(isset($bukus) && $bukus->count() > 0)
                    @foreach($bukus as $i => $buku)
                    @php
                        $ci = $i % 8;
                        $cc = $colorClasses[$ci];
                        $sc = $spineClasses[$ci];
                        $ic = $icons[$ci];
                    @endphp
                    <div class="book-3d-wrapper">
                        <div class="book-3d">
                            <div class="book-spine {{ $sc }}"></div>
                            <div class="book-front">
                                @if($buku->cover)
                                    <img src="{{ asset('storage/' . $buku->cover) }}"
                                         alt="Cover {{ $buku->judul }}" loading="lazy">
                                @else
                                    <div class="book-placeholder {{ $cc }}">
                                        <i class="{{ $ic }} ph-icon text-white"></i>
                                        <div class="ph-title">{{ $buku->judul }}</div>
                                        <div class="ph-author">{{ $buku->penulis }}</div>
                                    </div>
                                @endif
                                <div class="book-gloss"></div>
                            </div>
                        </div>
                        <div class="book-meta">
                            <div class="book-meta-title" title="{{ $buku->judul }}">{{ $buku->judul }}</div>
                            <div class="book-meta-author">{{ $buku->penulis }}</div>
                            <div class="flex flex-wrap justify-center gap-1 mt-1">
                                @if($buku->kategori)
                                    <span class="book-meta-badge">{{ $buku->kategori->nama_kategori }}</span>
                                @endif
                                <span class="book-stok-badge">
                                    <i class="fas fa-circle-check" style="font-size:7px"></i> {{ $buku->stok }} tersedia
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- Static placeholder books shown when DB is empty --}}
                    @foreach($placeholders as $i => $ph)
                    <div class="book-3d-wrapper">
                        <div class="book-3d">
                            <div class="book-spine {{ $ph['sc'] }}"></div>
                            <div class="book-front">
                                <div class="book-placeholder {{ $ph['c'] }}">
                                    <i class="{{ $ph['icon'] }} ph-icon text-white"></i>
                                    <div class="ph-title">{{ $ph['title'] }}</div>
                                    <div class="ph-author">{{ $ph['author'] }}</div>
                                </div>
                                <div class="book-gloss"></div>
                            </div>
                        </div>
                        <div class="book-meta">
                            <div class="book-meta-title">{{ $ph['title'] }}</div>
                            <div class="book-meta-author">{{ $ph['author'] }}</div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>

            <!-- CTA -->
            @auth
           
            @endauth

        </div>
    </section>

    <!-- ══════════ DIVIDER ══════════ -->
    <div class="section-divider"></div>

    <!-- ══════════ FOOTER ══════════ -->
    <footer class="bg-slate-900 text-slate-300 py-14 relative z-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-8">

                <!-- Brand -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-900/50">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <span class="font-black text-xl text-white">SIPUS<span class="text-indigo-400">.</span></span>
                        <p class="text-[10px] text-slate-500 font-medium -mt-0.5">Sistem Informasi Perpustakaan</p>
                    </div>
                </div>

                <!-- Copyright -->
                <div class="text-center text-xs font-medium text-slate-500">
                    &copy; {{ date('Y') }} SIPUS &mdash; Sistem Informasi Perpustakaan.<br class="md:hidden">
                    <span class="hidden md:inline"> </span>Dibuat dengan <i class="fas fa-heart text-rose-500 text-[10px]"></i> untuk kemajuan literasi.
                </div>

                <!-- Social links -->
                <div class="flex gap-3">
                    <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-sm hover:bg-indigo-600 hover:border-indigo-500 hover:text-white transition-all duration-200">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-sm hover:bg-sky-500 hover:border-sky-400 hover:text-white transition-all duration-200">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-sm hover:bg-pink-600 hover:border-pink-500 hover:text-white transition-all duration-200">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ══════════ SWEETALERT FEEDBACK ══════════ -->
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success', title: 'Sesi Dihentikan',
            text: "{{ session('success') }}",
            timer: 3500, showConfirmButton: false,
            toast: true, position: 'top-end'
        });
    </script>
    @endif
    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error', title: 'Akses Ditolak!',
            text: "{{ session('error') }}",
            confirmButtonColor: '#ef4444'
        });
    </script>
    @endif

</body>
</html>
