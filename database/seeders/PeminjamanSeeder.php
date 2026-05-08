<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    
   public function run(): void {
    for ($i = 1; $i <= 5; $i++) {
        \App\Models\Peminjaman::create([
            'siswa_id' => $i,
            'buku_id' => $i,
            'user_id' => 1,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam'
        ]);
    }
}
}
