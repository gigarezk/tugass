<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
   
    public function run(): void {
    \App\Models\Buku::create(['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun_terbit' => 2005, 'kategori_id' => 1, 'stok' => 10]);
    \App\Models\Buku::create(['judul' => 'Fisika Dasar', 'penulis' => 'Halliday', 'tahun_terbit' => 2010, 'kategori_id' => 2, 'stok' => 5]);
    \App\Models\Buku::create(['judul' => 'Sejarah Dunia', 'penulis' => 'H.G. Wells', 'tahun_terbit' => 2015, 'kategori_id' => 3, 'stok' => 3]);
    \App\Models\Buku::create(['judul' => 'Bumi', 'penulis' => 'Tere Liye', 'tahun_terbit' => 2014, 'kategori_id' => 1, 'stok' => 7]);
    \App\Models\Buku::create(['judul' => 'Biologi Modern', 'penulis' => 'Campbell', 'tahun_terbit' => 2012, 'kategori_id' => 2, 'stok' => 4]);
}
}
