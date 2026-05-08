<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    
   public function run(): void {
    $data = [
        ['nama' => 'Andi Pratama', 'nis' => '1001', 'kelas' => 'XII', 'jurusan' => 'RPL'],
        ['nama' => 'Siti Aminah', 'nis' => '1002', 'kelas' => 'XII', 'jurusan' => 'TKJ'],
        ['nama' => 'Budi Cahyono', 'nis' => '1003', 'kelas' => 'XI', 'jurusan' => 'MM'],
        ['nama' => 'Dewi Lestari', 'nis' => '1004', 'kelas' => 'XI', 'jurusan' => 'RPL'],
        ['nama' => 'Eko Saputra', 'nis' => '1005', 'kelas' => 'X', 'jurusan' => 'TKJ'],
    ];
    foreach ($data as $s) { \App\Models\Siswa::create($s); }
}
}
