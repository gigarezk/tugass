<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $denda = App\Models\Denda::create([
        'siswa_nama' => 'Dummy Tester',
        'buku_judul' => 'Buku Dummy',
        'tanggal_pinjam' => '2026-04-01',
        'tanggal_kembali_seharusnya' => '2026-04-10',
        'tanggal_dikembalikan' => '2026-04-20',
        'hari_terlambat' => 10,
        'jumlah_denda' => 10000
    ]);
    echo "Success: " . $denda->id;
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
