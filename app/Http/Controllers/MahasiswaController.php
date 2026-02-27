<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan data mahasiswa
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::with('matakuliah')->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Menampilkan form tambah data
     */
    public function create()
    {
        $matakuliah = Matakuliah::all();
        return view('mahasiswa.create', compact('matakuliah'));
    }

    /**
     * Menyimpan data mahasiswa
     */
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'nama' => 'required',
            'kelas' => 'required',
            'matakuliah_id' => 'required|exists:matakuliahs,id',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit data
     */
    public function edit($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $matakuliah = Matakuliah::all();

        return view('mahasiswa.edit', compact('mahasiswa', 'matakuliah'));
    }

    /**
     * Mengupdate data mahasiswa
     */
    public function update(Request $request, $nim)
    {
        $request->validate([
            'nama' => 'required',
            'kelas' => 'required',
            'matakuliah_id' => 'required|exists:matakuliahs,id',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($nim);
        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil diupdate');
    }

    /**
     * Menghapus data mahasiswa
     */
    public function destroy($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil dihapus');
    }
}
