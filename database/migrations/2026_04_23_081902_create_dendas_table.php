<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dendas', function (Blueprint $table) {
            $table->id();
            // Data disave sebagai teks statis, bukan relasi ID, 
            // agar data laporan tetap utuh sekalipun buku atau siswa terhapus di database
            $table->string('siswa_nama');
            $table->string('buku_judul');
            
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali_seharusnya');
            $table->date('tanggal_dikembalikan');
            
            $table->integer('hari_terlambat')->default(0);
            $table->integer('jumlah_denda')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dendas');
    }
};
