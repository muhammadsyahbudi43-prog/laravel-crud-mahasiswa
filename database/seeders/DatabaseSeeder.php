<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash; // Tambahan: Cara yang lebih modern

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // SUDAH DIPERBAIKI (tambah t)
        ]);

        // 2. Jalankan Seeder Lainnya secara berurutan
        $this->call([
            // Pastikan ProdukTableSeeder sudah benar namanya
            ProdukTableSeeder::class,
        ]);
    }
}