<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    // Daftar kolom yang boleh diisi manual
    protected $fillable = ['nama', 'id_kategori', 'qty', 'harga_beli', 'harga_jual'];
}