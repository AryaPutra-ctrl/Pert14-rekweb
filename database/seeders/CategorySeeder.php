<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // 5 kategori
        foreach (['Teknologi', 'Aksesoris', 'Buku', 'Alat Tulis', 'Perabot Kantor'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
