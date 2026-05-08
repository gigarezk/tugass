<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function index() {
        $siswas = Siswa::latest()->get();
        return view('siswas.index', compact('siswas'));
    }

    public function create() {
        return view('siswas.addsiswa');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'nullable|string|max:50|unique:siswas,nis',
            'kelas' => 'nullable|string|max:50',
            'jurusan' => 'nullable|string|max:100',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswa.index')->with('success', 'Data anggota (Siswa) baru berhasil ditambahkan!');
    }

    public function edit($id) {
        $siswa = Siswa::findOrFail($id);
        return view('siswas.editsiswa', compact('siswa'));
    }

    public function update(Request $request, $id) {
        $siswa = Siswa::findOrFail($id);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'nullable|string|max:50|unique:siswas,nis,' . $siswa->id,
            'kelas' => 'nullable|string|max:50',
            'jurusan' => 'nullable|string|max:100',
        ]);

        $siswa->update($validated);

        return redirect()->route('siswa.index')->with('success', 'Data spesifik anggota berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data anggota berhasil dikeluarkan (dihapus permanen) dari sistem!');
    }
}