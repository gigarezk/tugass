<?php
$files = array_merge(
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/*/*.blade.php'),
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/layouts/*.blade.php')
);

foreach($files as $f){
    if(is_file($f)){
        $content = file_get_contents($f);
        
        // 1. Strip out ANY existing cdn.tailwindcss.com script
        $content = preg_replace('/<script src="https:\/\/cdn\.tailwindcss\.com"><\/script>\s*/s', '', $content);
        
        // 2. Strip out our injected blocks
        $content = preg_replace('/<script>\s*const sipusThemeColor.*?<\/script>\s*/s', '', $content);
        $content = preg_replace('/<!-- Dynamic Theme Config -->\s*/s', '', $content);

        // 3. Inject correctly
        $injection = <<<EOD
    <!-- Dynamic Theme Config -->
    <script>
        const sipusThemeColor = localStorage.getItem('sipus_theme_color') || '#4f46e5';
        window.tailwind = {
            config: {
                theme: {
                    extend: {
                        colors: {
                            indigo: {
                                50: sipusThemeColor + '1A',
                                100: sipusThemeColor + '33',
                                200: sipusThemeColor + '4D',
                                300: sipusThemeColor + '66',
                                400: sipusThemeColor + 'CC',
                                500: sipusThemeColor + 'E6',
                                600: sipusThemeColor,
                                700: sipusThemeColor,
                                800: sipusThemeColor,
                                900: sipusThemeColor,
                            }
                        }
                    }
                }
            }
        };
        document.addEventListener('DOMContentLoaded', () => {
            const style = document.createElement('style');
            style.innerHTML = `
                .sidebar-link.active { background-color: \${sipusThemeColor} !important; border-color: \${sipusThemeColor} !important; box-shadow: 0 4px 14px 0 \${sipusThemeColor}50 !important; }
                .text-indigo-600 { color: \${sipusThemeColor} !important; }
                .bg-indigo-600 { background-color: \${sipusThemeColor} !important; }
            `;
            document.head.appendChild(style);
        });
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
EOD;

        $content = str_replace('</head>', $injection, $content);
        
        file_put_contents($f, $content);
        echo "Processed $f\n";
    }
}
