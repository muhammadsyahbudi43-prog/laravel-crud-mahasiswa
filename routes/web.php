<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MahasiswaController;

Route::resource('mahasiswa', MahasiswaController::class);

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama (Modul 1a)
Route::get('/', function () {
    return view('welcome');
});

// Halaman Profil Terpisah (Modul 1a)
Route::get('/profil', function () {
    return view('profil');
});

// --- RUTE BARU MODUL 1b (CV STATIS) ---
Route::get('/cv', function () {
    return view('cv');
});

// --- RUTE CRUD PRODUK (DATABASE) ---
Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/produk/tambah', [ProdukController::class, 'create']);
Route::post('/produk/simpan', [ProdukController::class, 'store']);
Route::get('/produk/edit/{id}', [ProdukController::class, 'edit']);
Route::post('/produk/update/{id}', [ProdukController::class, 'update']);
Route::delete('/produk/hapus/{id}', [ProdukController::class, 'destroy']);