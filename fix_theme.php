<?php
$files = array_merge(
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/*/*.blade.php'),
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/layouts/*.blade.php')
);

$count = 0;
foreach($files as $f){
    if(is_file($f)){
        $content = file_get_contents($f);
        $original = $content;

        // 1. Remove the old injected block at </head>
        $content = preg_replace('/\s*<!-- Dynamic Theme Config -->.*?<\/head>/s', "\n</head>", $content);

        // 2. We inject the dynamic config BEFORE cdn.tailwindcss.com
        $newConfig = <<<EOD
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
        
        // Setup direct style overrides safely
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
EOD;

        $content = str_replace('<script src="https://cdn.tailwindcss.com"></script>', $newConfig, $content);

        if($content !== $original){
            file_put_contents($f, $content);
            echo "Processed $f\n";
            $count++;
        }
    }
}
echo "Total modified: $count\n";
