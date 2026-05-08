<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Denda;

class PeminjamanController extends Controller
{
    /**
     * Baca batas pinjam dari cookie pengaturan.
     * Cookie diset JavaScript (plain), dikecualikan dari enkripsi Laravel
     * via bootstrap/app.php -> encryptCookies(except: ['sipus_batas_pinjam'])
     */
    private function getBatasPinjam(Request $request): int
    {
        // Coba baca via Request helper (sudah dikecualikan dari enkripsi)
        $val = $request->cookie('sipus_batas_pinjam');

        // Fallback ke superglobal PHP jika masih null
        if ($val === null && isset($_COOKIE['sipus_batas_pinjam'])) {
            $val = $_COOKIE['sipus_batas_pinjam'];
        }

        $days = (int) $val;
        return ($days >= 1 && $days <= 365) ? $days : 30;
    }

    public function index() {
        $peminjamans = Peminjaman::with(['buku', 'siswa'])->latest()->get();
        return view('peminjamans.index', compact('peminjamans'));
    }

    public function create() {
        $bukus = Buku::where('stok', '>', 0)->get();
        $siswas = Siswa::all();
        $users = User::all();
        return view('peminjamans.addpeminjaman', compact('bukus', 'siswas', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'       => 'required|exists:siswas,id',
            'buku_id'        => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        if ($request->tanggal_kembali) {
            $limitDays = $this->getBatasPinjam($request);
            $maxDate   = \Carbon\Carbon::parse($request->tanggal_pinjam)->addDays($limitDays);
            if (\Carbon\Carbon::parse($request->tanggal_kembali)->greaterThan($maxDate)) {
                return back()
                    ->with('error', "Masa peminjaman tidak boleh melebihi batas maksimal {$limitDays} hari yang telah dikonfigurasi!")
                    ->withInput();
            }
        }

        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku telah habis!');
        }

        Peminjaman::create([
            'siswa_id'        => $request->siswa_id,
            'buku_id'         => $request->buku_id,
            'user_id'         => Auth::id() ?? 1,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'dipinjam',
        ]);

        // Kurangi stok buku
        $buku->stok -= 1;
        $buku->save();

        return redirect()->route('peminjaman.index')->with('success', 'Transaksi peminjaman berhasil disimpan!');
    }

    public function returnBook(Request $request, $id)
    {
        $peminjaman = Peminjaman::with(['buku', 'siswa'])->findOrFail($id);

        // Tambah stok buku secara otomatis
        $buku = Buku::findOrFail($peminjaman->buku_id);
        if ($buku) {
            $buku->stok += 1;
            $buku->save();
        }

        $tanggalDikembalikan = \Carbon\Carbon::now();
        
        // Ambil dari request (frontend) agar sinkron dengan pop-up konfirmasi
        $hariTelat = (int) $request->input('hari_terlambat', 0);
        $jumlahDenda = (int) $request->input('jumlah_denda', 0);

        // Ambil tarif denda per hari yang dikirim frontend (dari localStorage)
        $tarifDendaPerHari = (int) $request->input('denda_per_hari', 0);

        // Fallback hitung otomatis backend jika frontend tidak mengirimkan namun ada tanggal kembali
        if ($hariTelat === 0 && $peminjaman->tanggal_kembali) {
            $dueDate = \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
            $today = $tanggalDikembalikan->copy()->startOfDay();
            if ($today->greaterThan($dueDate)) {
                $hariTelat = $today->diffInDays($dueDate);
                // Gunakan tarif dari frontend jika ada, fallback cookie, lalu default 10000
                if ($tarifDendaPerHari <= 0) {
                    $cookieVal = $request->cookie('sipus_denda_per_hari');
                    $tarifDendaPerHari = ($cookieVal !== null) ? (int) $cookieVal : 10000;
                }
                $jumlahDenda = $hariTelat * $tarifDendaPerHari;
            }
        }

        // Kalkulasi Credit Score (Kurangi 5 poin per hari) jika telat
        if ($hariTelat > 0) {
            $siswa = $peminjaman->siswa;
            if ($siswa) {
                $poinMinus = $hariTelat * 5;
                $siswa->credit_score = max(0, $siswa->credit_score - $poinMinus); // Jangan sampai negatif
                $siswa->save();
            }
        }

        // Simpan data denda ke tabel dendas jika ada keterlambatan
        if ($hariTelat > 0 && $jumlahDenda > 0) {
            // Pastikan tanggal_kembali_seharusnya tidak NULL (kolom NOT NULL di DB)
            $tanggalKembaliSeharusnya = $peminjaman->tanggal_kembali
                ?? $tanggalDikembalikan->toDateString();

            try {
                Denda::create([
                    'siswa_nama'                 => optional($peminjaman->siswa)->nama ?? 'Siswa Terhapus',
                    'buku_judul'                 => optional($peminjaman->buku)->judul ?? 'Buku Terhapus',
                    'tanggal_pinjam'             => $peminjaman->tanggal_pinjam,
                    'tanggal_kembali_seharusnya' => $tanggalKembaliSeharusnya,
                    'tanggal_dikembalikan'       => $tanggalDikembalikan->toDateString(),
                    'hari_terlambat'             => $hariTelat,
                    'jumlah_denda'               => $jumlahDenda,
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal menyimpan denda: ' . $e->getMessage(), [
                    'peminjaman_id' => $peminjaman->id,
                    'hari_terlambat' => $hariTelat,
                    'jumlah_denda' => $jumlahDenda,
                ]);
            }
        }

        // Hapus riwayat peminjaman dari tabel aktif agar hilang dari daftar
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Buku berhasil dikembalikan, data denda masuk ke Laporan Denda, dan transaksi dihapus dari daftar aktif!');
    }

    public function edit($id) {
        $peminjaman = Peminjaman::findOrFail($id);
        $bukus  = Buku::all();
        $siswas = Siswa::all();
        $users  = User::all();
        return view('peminjamans.editpeminjaman', compact('peminjaman', 'bukus', 'siswas', 'users'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'siswa_id'       => 'required|exists:siswas,id',
            'buku_id'        => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        if ($request->tanggal_kembali) {
            $limitDays = $this->getBatasPinjam($request);
            $maxDate   = \Carbon\Carbon::parse($request->tanggal_pinjam)->addDays($limitDays);
            if (\Carbon\Carbon::parse($request->tanggal_kembali)->greaterThan($maxDate)) {
                return back()
                    ->with('error', "Masa peminjaman tidak boleh melebihi batas maksimal {$limitDays} hari yang telah dikonfigurasi!")
                    ->withInput();
            }
        }

        $peminjaman = Peminjaman::findOrFail($id);

        $bukuLamaId = $peminjaman->buku_id;
        $bukuBaruId = $request->buku_id;

        // Logika Tukar Buku (jika diubah admin)
        if ($bukuLamaId != $bukuBaruId) {
            $newBook = Buku::findOrFail($bukuBaruId);
            if ($newBook->stok <= 0) {
                return back()->with('error', 'Stok buku pengganti telah habis, silakan pilih buku yang tersedia!');
            }
            $newBook->decrement('stok');

            $oldBook = Buku::find($bukuLamaId);
            if ($oldBook) {
                $oldBook->increment('stok');
            }
        }

        $peminjaman->update([
            'siswa_id'        => $request->siswa_id,
            'buku_id'         => $request->buku_id,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data transaksi peminjaman berhasil diperbarui ke dalam sistem!');
    }
}