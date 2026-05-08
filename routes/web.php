<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DendaController;
use App\Models\Buku;

Route::get('/', function () {
    $bukus = Buku::with('kategori')->latest()->take(8)->get();
    return view('welcome', compact('bukus'));
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::middleware('auth')->group(function () {
    Route::prefix('buku')->group(function () {
    Route::get('/', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/add', [BukuController::class, 'create'])->name('buku.add');
    Route::post('/add', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/edit/{id}', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/edit/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/delete/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
});
Route::prefix('kategori')->group(function () {
    Route::get('/', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/add', [KategoriController::class, 'create'])->name('kategori.add');
    Route::post('/add', [KategoriController::class, 'store'])->name('kategori.store');
    Route::get('/edit/{id}', [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/edit/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/delete/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
});

Route::prefix('peminjaman')->group(function () {
    Route::get('/', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/add', [PeminjamanController::class, 'create'])->name('peminjaman.add');
    Route::post('/add', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/edit/{id}', [PeminjamanController::class, 'edit'])->name('peminjaman.edit');
    Route::put('/edit/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
    Route::patch('/return/{id}', [PeminjamanController::class, 'returnBook'])->name('peminjaman.return');
});

Route::prefix('laporan-denda')->group(function () {
    Route::get('/', [DendaController::class, 'index'])->name('denda.index');
});

Route::prefix('siswa')->group(function () {
    Route::get('/', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/add', [SiswaController::class, 'create'])->name('siswa.add');
    Route::post('/add', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/edit/{id}', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/edit/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/delete/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
});

Route::prefix('user')->group(function () {
    Route::get('/', function () {
        return view('users.index');
    })->name('user.index');
    Route::get('/add', function () {
        return view('users.adduser');
    })->name('user.add');
    Route::get('/edit/{id}', function () {
        return view('users.edituser');
    })->name('user.edit');
});


Route::get('/layout', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');

});