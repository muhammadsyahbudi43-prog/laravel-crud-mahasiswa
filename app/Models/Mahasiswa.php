<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Nama tabel (opsional, tapi aman ditulis)
    protected $table = 'mahasiswas';

    // Primary key adalah NIM
    protected $primaryKey = 'nim';

    // Karena NIM bukan integer
    public $incrementing = false;

    // Tipe primary key
    protected $keyType = 'string';

    // Field yang boleh diisi (WAJIB untuk create & update)
    protected $fillable = [
        'nim',
        'nama',
        'kelas',
        'matakuliah'
    ];
}
