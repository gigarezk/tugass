<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Denda;
use Carbon\Carbon;

class DendaController extends Controller
{
    public function index()
    {
        $dendas = Denda::latest()->get();
        $totalPendapatan = Denda::sum('jumlah_denda');
        
        $totalBulanIni = Denda::whereMonth('created_at', Carbon::now()->month)
                              ->whereYear('created_at', Carbon::now()->year)
                              ->sum('jumlah_denda');

        return view('dendas.index', compact('dendas', 'totalPendapatan', 'totalBulanIni'));
    }
}
