<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop tabel raks yang lama (berisi kolom tidak proper)
        Schema::dropIfExists('raks');

        // Buat ulang tabel raks dengan struktur yang benar
        Schema::create('raks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_rak');
            $table->string('lokasi')->nullable();
            $table->timestamps();
        });

        // Tambahkan kolom rak_id ke tabel bukus (nullable, opsional)
        Schema::table('bukus', function (Blueprint $table) {
            $table->foreignId('rak_id')->nullable()->constrained('raks')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropForeign(['rak_id']);
            $table->dropColumn('rak_id');
        });

        Schema::dropIfExists('raks');
    }
};
