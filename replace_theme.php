<?php
$files = array_merge(
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/*/*.blade.php'),
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/layouts/*.blade.php')
);

$replacement = <<<EOD
    <!-- Dynamic Theme Config -->
    <script>
        const sipusThemeColor = localStorage.getItem('sipus_theme_color') || '#4f46e5';
        tailwind.config = {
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
        };
        document.write(`
            <style>
                .sidebar-link.active { background-color: \${sipusThemeColor} !important; box-shadow: 0 4px 14px 0 \${sipusThemeColor}50 !important; }
                .text-indigo-600 { color: \${sipusThemeColor} !important; }
                .bg-indigo-600 { background-color: \${sipusThemeColor} !important; }
            </style>
        `);
    </script>
</head>
EOD;

$count = 0;
foreach($files as $f){
    if(is_file($f)){
        $content = file_get_contents($f);
        $original = $content;

        // Strip previous injected theme config if exists to prevent duplicates
        $content = preg_replace('/<!-- Dynamic Theme Config -->.*?<\/head>/s', "</head>", $content);

        // Replace </head> with dynamic theme config that includes </head>
        $content = str_replace("</head>", $replacement, $content);

        if($content !== $original){
            file_put_contents($f, $content);
            echo "Processed $f\n";
            $count++;
        }
    }
}
echo "Total modified: $count\n";
