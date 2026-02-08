<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::create([
            'title' => 'Belajar Laravel di IKMI',
            'content' => 'Latihan praktikum fitur artisan, model, dan seeder.'
        ]);
    }
}