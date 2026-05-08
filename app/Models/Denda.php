<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $fillable = [
        'siswa_nama',
        'buku_judul',
        'tanggal_pinjam',
        'tanggal_kembali_seharusnya',
        'tanggal_dikembalikan',
        'hari_terlambat',
        'jumlah_denda',
    ];
}
