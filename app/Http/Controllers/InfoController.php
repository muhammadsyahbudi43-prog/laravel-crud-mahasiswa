<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class InfoController extends Controller
{
    // ======================
    // PRAKTIKUM 5a
    // ======================

    public function halo()
    {
        return "Halo! Ini adalah respon dari InfoController.";
    }

    public function kampus()
    {
        return "Saya kuliah di STMIK IKMI Cirebon";
    }


    // ======================
    // PRAKTIKUM 5b
    // ======================

    public function dosen(): View
    {
        $namaDosen = "Rudi Kurniawan, S.Kom., M.T.";
        $matkul = "Pemrograman Web Lanjut";
        $mahasiswa = ["Andi", "Budi", "Siti", "Dedi", "Rahmat", "Fajar"];
        $tahun = "2025/2026";

        return view('info_dosen', [
            'nama' => $namaDosen,
            'mata_kuliah' => $matkul,
            'list_mhs' => $mahasiswa,
            'tahun' => $tahun
        ]);
    }


    // ======================
    // PRAKTIKUM 5c
    // ======================

    public function detailMahasiswa($nama, $nim): View
    {
        return view('detail_mahasiswa', [
            'nama_mhs' => $nama,
            'nim_mhs' => $nim
        ]);
    }
}