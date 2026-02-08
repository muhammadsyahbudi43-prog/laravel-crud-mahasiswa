<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProdukTableSeeder extends Seeder
{
    /**
     * Jalankan database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Menghapus data lama agar tidak duplikat saat seeder dijalankan ulang (Opsional)
        // DB::table('produks')->truncate(); 

        DB::table('produks')->insert([
            [
                'nama'        => 'Meja',
                'id_kategori' => 1,
                'qty'         => 12,
                'harga_beli'  => 50000,
                'harga_jual'  => 540000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nama'        => 'Kursi',
                'id_kategori' => 1,
                'qty'         => 12,
                'harga_beli'  => 40000,
                'harga_jual'  => 450000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}