<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Siswa;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard utama admin
     */
    public function index()
    {
        $ready = Buku::sum('stok') ?? 0;
        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $total = $ready + $dipinjam;
        $peminjam = Siswa::count();

        return view('layouts.master', compact('ready', 'dipinjam', 'total', 'peminjam'));
    }
}
