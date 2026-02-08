<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::all();
        return view('produk.index', compact('produks'));
    }

    public function create()
    {
        return view('produk.tambah');
    }

    public function store(Request $request)
    {
        // PENGAMAN 1: Validasi Input
        // Memastikan field tidak kosong dan harga berupa angka
        $request->validate([
            'nama' => 'required|min:3',
            'qty' => 'required|numeric',
            'harga_jual' => 'required|numeric',
        ]);

        Produk::create($request->all());
        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        // PENGAMAN 2: Fail if Not Found
        // Jika ID tidak ada di DB, dia akan otomatis memunculkan halaman 404
        // bukan error putih berantakan
        $produk = Produk::findOrFail($id); 
        
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        // PENGAMAN 3: Validasi saat Update
        $request->validate([
            'nama' => 'required|min:3',
            'qty' => 'required|numeric',
            'harga_jual' => 'required|numeric',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update($request->all());

        return redirect('/produk')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // PENGAMAN 4: Proteksi Hapus
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect('/produk')->with('success', 'Produk berhasil dihapus!');
    }
}