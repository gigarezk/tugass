{{--
    Komponen: <x-sipus-head title="Judul Halaman" />
    Menyediakan: meta tags, Google Fonts, Font Awesome, SweetAlert2,
                 Tailwind CDN, Dynamic Theme (mixWhite/mixBlack),
                 serta DOMContentLoaded handler untuk animasi & konfirmasi.

    Props opsional:
      - $title   : string — judul tab browser (default: "SIPUS Admin")
      - $extraCss: string — CSS tambahan spesifik halaman
--}}
@props(['title' => 'SIPUS Admin', 'extraCss' => ''])

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title }}</title>

{{-- Preconnect CDN agar koneksi dibuka lebih awal --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
<link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
<link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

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
    .sidebar-link:hover  { background: #1e293b; color: #fff; }
    .sidebar-link.active { background: #4f46e5; color: #fff; box-shadow: 0 4px 14px 0 rgba(79,70,229,0.3); }

    .input-focus-ring:focus-within {
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        border-color: #4f46e5;
    }

    ::-webkit-scrollbar       { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #334155; border-radius: 99px; }

    {{ $extraCss }}
</style>

<script src="https://cdn.tailwindcss.com"></script>

{{-- ── Dynamic Theme (harus setelah Tailwind agar bisa override config) ── --}}
<script>
    const sipusThemeColor = localStorage.getItem('sipus_theme_color') || '#4f46e5';

    function mixWhite(hex, pct) {
        hex = hex.replace('#','');
        let r = parseInt(hex.slice(0,2),16), g = parseInt(hex.slice(2,4),16), b = parseInt(hex.slice(4,6),16);
        r = Math.round(r + (255-r)*pct); g = Math.round(g + (255-g)*pct); b = Math.round(b + (255-b)*pct);
        return '#'+(1<<24|r<<16|g<<8|b).toString(16).slice(1);
    }
    function mixBlack(hex, pct) {
        hex = hex.replace('#','');
        let r = parseInt(hex.slice(0,2),16), g = parseInt(hex.slice(2,4),16), b = parseInt(hex.slice(4,6),16);
        r = Math.round(r*(1-pct)); g = Math.round(g*(1-pct)); b = Math.round(b*(1-pct));
        return '#'+(1<<24|r<<16|g<<8|b).toString(16).slice(1);
    }

    tailwind.config = {
        theme: { extend: { colors: { indigo: {
            50:  mixWhite(sipusThemeColor, 0.9),
            100: mixWhite(sipusThemeColor, 0.8),
            200: mixWhite(sipusThemeColor, 0.6),
            300: mixWhite(sipusThemeColor, 0.4),
            400: mixWhite(sipusThemeColor, 0.2),
            500: sipusThemeColor,
            600: sipusThemeColor,
            700: mixBlack(sipusThemeColor, 0.15),
            800: mixBlack(sipusThemeColor, 0.3),
            900: mixBlack(sipusThemeColor, 0.45),
        }}}}
    };

    document.addEventListener('DOMContentLoaded', () => {
        // ── Apply dynamic sidebar active color & optional settings ──
        let extraStyles = `.sidebar-link.active { background-color:${sipusThemeColor}!important; box-shadow:0 4px 14px 0 ${sipusThemeColor}50!important; }`;

        if (localStorage.getItem('sipus_animasi') === 'false') {
            extraStyles += ' *,*::before,*::after{transition:none!important;animation:none!important;}';
        }
        if (localStorage.getItem('sipus_date_header') === 'false') {
            extraStyles += ' #live-date{display:none!important;}';
        }

        const s = document.createElement('style');
        s.innerHTML = extraStyles;
        document.head.appendChild(s);

        // ── Tanggal Live Header ──
        const el = document.getElementById('live-date');
        if (el) {
            const D = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            const M = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            const now = new Date();
            el.textContent = `${D[now.getDay()]}, ${now.getDate()} ${M[now.getMonth()]} ${now.getFullYear()}`;
        }

        // ── Bypass konfirmasi SweetAlert jika dinonaktifkan ──
        if (localStorage.getItem('sipus_konfirmasi') === 'false' && window.Swal) {
            const orig = window.Swal.fire;
            window.Swal.fire = function(opts) {
                // Tetap tampilkan dialog denda
                if (opts && opts.title !== '⚠️ Ada Denda!' && opts.showCancelButton) {
                    return Promise.resolve({ isConfirmed: true });
                }
                return orig.apply(this, arguments);
            };
        }

        // ── Flash success via SweetAlert (dari session Laravel) ──
        // dihandle di masing-masing view karena butuh data PHP
    });
</script>
