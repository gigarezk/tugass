<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    
   public function run(): void {
    \App\Models\User::create(['name' => 'Admin Perpustakaan', 'email' => 'admin@mail.com', 'password' => bcrypt('password'), 'role' => 'admin']);
    \App\Models\User::create(['name' => 'Petugas Satu', 'email' => 'petugas@mail.com', 'password' => bcrypt('password'), 'role' => 'petugas']);
}
}
