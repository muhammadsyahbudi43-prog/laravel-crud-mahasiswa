<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;

Route::get('/halo', [InfoController::class, 'halo']);
Route::get('/ikmi', [InfoController::class, 'kampus']);
Route::get('/dosen', [InfoController::class, 'dosen']);
Route::get('/mahasiswa/{nama}/{nim}', [InfoController::class, 'detailMahasiswa']);
Route::resource('produk', ProdukController::class);
Route::resource('koleksi', BukuController::class);
Route::resource('kategori', KategoriController::class);

Route::get('/', function () {
    return view('welcome');
});

// Update Dashboard untuk Tugas Mandiri 1
Route::get('/dashboard', function () {
    $totalMahasiswa = \App\Models\Mahasiswa::count(); 
    $totalMatkul = \App\Models\Matakuliah::count();
    
    return view('dashboard', compact('totalMahasiswa', 'totalMatkul'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 1. Definisikan Route Delete secara manual agar bisa dipasang Middleware Custom
    // WAJIB tambah ->name(...) agar route('mahasiswa.destroy') di Blade bisa jalan
    Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])
        ->middleware('App\Http\Middleware\CheckEmailIkmi')
        ->name('mahasiswa.destroy');

    // 2. Resource Mahasiswa (kecuali destroy karena sudah didefinisikan secara manual di atas)
    Route::resource('mahasiswa', MahasiswaController::class)->except(['destroy']);
    
    // 3. Resource Matakuliah
    Route::resource('matakuliah', MatakuliahController::class);
});

require __DIR__.'/auth.php';