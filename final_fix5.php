<?php
$files = array_merge(
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/*/*.blade.php'),
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/layouts/*.blade.php')
);

$newInjection = <<<EOD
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
                .sidebar-link.active { background-color: \${sipusThemeColor} !important; border-color: \${sipusThemeColor} !important; box-shadow: 0 4px 14px 0 \${sipusThemeColor}50 !important; }
                \${extraStyles}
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
EOD;

foreach($files as $f){
    if(is_file($f)){
        $content = file_get_contents($f);
        
        // Strip out the previous cdn.tailwindcss.com script tags anywhere in head
        $content = preg_replace('/<script src="https:\/\/cdn\.tailwindcss\.com"><\/script>\s*/s', '', $content);

        // Strip out the previous Dynamic Theme Config
        $content = preg_replace('/<!-- Dynamic Theme Config -->.*?<\/script>\s*<\/head>/s', '</head>', $content);
        $content = preg_replace('/<!-- Dynamic Theme Config -->.*?<\/head>/s', '</head>', $content);

        // Inject the new one BEFORE </head>
        $content = str_replace('</head>', $newInjection, $content);
        
        file_put_contents($f, $content);
        echo "Processed $f\n";
    }
}
