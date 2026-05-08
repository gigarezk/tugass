<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    // Paksa Laravel menggunakan nama tabel ini, bukan 'peminjamen'
    protected $table = 'peminjamans';

    protected $fillable = [
        'siswa_id', 
        'buku_id', 
        'user_id', 
        'tanggal_pinjam', 
        'tanggal_kembali', 
        'tanggal_dikembalikan',
        'denda',
        'status'
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}