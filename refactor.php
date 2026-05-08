<?php

$files = [
    'resources/views/layouts/master.blade.php' => ['title' => 'Dashboard | SIPUS Admin', 'active' => 'dashboard'],
    'resources/views/peminjamans/index.blade.php' => ['title' => 'Daftar Peminjaman | SIPUS Admin', 'active' => 'peminjaman'],
    'resources/views/peminjamans/addpeminjaman.blade.php' => ['title' => 'Catat Peminjaman | SIPUS Admin', 'active' => 'peminjaman'],
    'resources/views/peminjamans/editpeminjaman.blade.php' => ['title' => 'Edit Peminjaman | SIPUS Admin', 'active' => 'peminjaman'],
    'resources/views/bukus/index.blade.php' => ['title' => 'Daftar Buku | SIPUS Admin', 'active' => 'buku'],
    'resources/views/bukus/addbuku.blade.php' => ['title' => 'Tambah Buku Pertama | SIPUS Admin', 'active' => 'buku'],
    'resources/views/bukus/editbuku.blade.php' => ['title' => 'Edit Data Buku | SIPUS Admin', 'active' => 'buku'],
];

foreach ($files as $file => $config) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);

    // Replace Head
    // We want to keep chart.js in master.blade.php
    $extraHead = "";
    if (strpos($file, 'master.blade.php') !== false) {
        $extraHead = "\n    <script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>\n" .
                     "    <style>\n" .
                     "        .stat-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }\n" .
                     "        .stat-card:hover { transform: translateY(-4px); }\n" .
                     "        .quick-action:hover .quick-icon { transform: scale(1.15) rotate(-5deg); transition: transform 0.25s ease; }\n" .
                     "        .quick-icon { transition: transform 0.25s ease; }\n" .
                     "        @keyframes count-up { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }\n" .
                     "        .animate-count { animation: count-up 0.5s ease forwards; }\n" .
                     "    </style>";
    }

    $headReplacement = "<head>\n    <x-sipus-head title=\"{$config['title']}\" />{$extraHead}\n</head>";
    
    // Replace EVERYTHING between <head> and </head>
    $content = preg_replace('/<head>.*?<\/head>/s', $headReplacement, $content);

    // Replace Sidebar
    // Sidebar is between <aside class="w-64 bg-slate-900..." and </aside>
    $sidebarReplacement = "<x-sipus-sidebar active=\"{$config['active']}\" />";
    $content = preg_replace('/<aside\b[^>]*>.*?<\/aside>/s', $sidebarReplacement, $content);

    // Also remove the "<!-- ========== SIDEBAR ========== -->" to clean it up slightly if needed, but not required
    // Let's remove the script section for document.getElementById('live-date').textContent at the end
    // It's usually like:
    // <script>
    //     const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    // ...
    //     document.getElementById('live-date').textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
    // ...
    // </script>
    // 
    // In master: the script also contains chart.js logic. So I will only replace the live-date logic in master, or keep it carefully.
    // In other views, it's safer to just replace precisely. 
    // Let's do simple str_replace for the common live-date code to avoid breaking chart logic.
    $liveDateScript = "const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];\n    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];\n    const now = new Date();\n    document.getElementById('live-date').textContent = `\${days[now.getDay()]}, \${now.getDate()} \${months[now.getMonth()]} \${now.getFullYear()}`;";
    
    // some might have `${days[now.getDay()]}, ...` and some might have `${days[now...` we can just use regex
    $content = preg_replace('/const days = \[.*?document\.getElementById\(\'live-date\'\)\.textContent = .*?;/s', '// Date initialized via component component head', $content);

    file_put_contents($file, $content);
    echo "Processed $file\n";
}

// Do the same for Siswa & Kategori & Pengaturan & Users
$moreFiles = [
    'resources/views/siswas/index.blade.php' => ['title' => 'Data Siswa | SIPUS Admin', 'active' => 'siswa'],
    'resources/views/siswas/addsiswa.blade.php' => ['title' => 'Tambah Siswa | SIPUS Admin', 'active' => 'siswa'],
    'resources/views/siswas/editsiswa.blade.php' => ['title' => 'Edit Siswa | SIPUS Admin', 'active' => 'siswa'],
    
    'resources/views/kategoris/index.blade.php' => ['title' => 'Kategori Buku | SIPUS Admin', 'active' => 'kategori'],
    'resources/views/kategoris/addkategori.blade.php' => ['title' => 'Tambah Kategori | SIPUS Admin', 'active' => 'kategori'],
    'resources/views/kategoris/editkategori.blade.php' => ['title' => 'Edit Kategori | SIPUS Admin', 'active' => 'kategori'],

    'resources/views/pengaturan/index.blade.php' => ['title' => 'Pengaturan Global | SIPUS Admin', 'active' => 'pengaturan'],
    
    'resources/views/users/index.blade.php' => ['title' => 'Data Pengguna | SIPUS Admin', 'active' => 'pengaturan'],
    'resources/views/users/adduser.blade.php' => ['title' => 'Tambah Pengguna | SIPUS Admin', 'active' => 'pengaturan'],
    'resources/views/users/edituser.blade.php' => ['title' => 'Edit Pengguna | SIPUS Admin', 'active' => 'pengaturan'],
];

foreach ($moreFiles as $file => $config) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);

    $headReplacement = "<head>\n    <x-sipus-head title=\"{$config['title']}\" />\n</head>";
    $content = preg_replace('/<head>.*?<\/head>/s', $headReplacement, $content);

    $sidebarReplacement = "<x-sipus-sidebar active=\"{$config['active']}\" />";
    $content = preg_replace('/<aside\b[^>]*>.*?<\/aside>/s', $sidebarReplacement, $content);

    $content = preg_replace('/const days = \[.*?document\.getElementById\(\'live-date\'\)\.textContent = .*?;/s', '// Date initialized via component component head', $content);

    file_put_contents($file, $content);
    echo "Processed $file\n";
}

echo "Done replacing components.\n";
