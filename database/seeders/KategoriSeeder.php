<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
   
   public function run(): void {
    \App\Models\Kategori::create(['nama_kategori' => 'Fiksi', 'keterangan' => 'Buku karangan/cerita']);
    \App\Models\Kategori::create(['nama_kategori' => 'Sains', 'keterangan' => 'Buku ilmu pengetahuan alam']);
    \App\Models\Kategori::create(['nama_kategori' => 'Sejarah', 'keterangan' => 'Buku peristiwa masa lalu']);
}
}
