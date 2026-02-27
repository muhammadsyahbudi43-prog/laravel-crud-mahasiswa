<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View; // Tambahan untuk standar Laravel 12

class BukuController extends Controller
{
    /**
     * Soal 2: Menampilkan daftar buku
     */
    public function index(): View
    {
        // Menyiapkan array data buku (Minimal 3 judul)
        $data_buku = ['Laskar Pelangi', 'Bumi Manusia', 'Filosofi Teras', 'Negeri 5 Menara'];

        // Kirim ke view 'perpus_index'
        return view('perpus_index', compact('data_buku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Soal 3: Menampilkan detail buku berdasarkan ID
     */
    public function show(string $id)
    {
        return "Anda sedang melihat detail buku dengan Kode: [ID-BUKU: " . $id . "]";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}