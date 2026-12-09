<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $teknologi = Category::firstOrCreate(['name' => 'Teknologi']);

        // 3 data produk asli (manual)
        Product::create([
            'category_id' => $teknologi->id,
            'title'       => 'Laptop Lenovo',
            'description' => 'Laptop untuk kebutuhan perkuliahan',
            'price'       => 8000000,
            'stock'       => 10,
        ]);

        Product::create([
            'category_id' => $teknologi->id,
            'title'       => 'Mouse Logitech',
            'description' => 'Mouse wireless untuk komputer',
            'price'       => 250000,
            'stock'       => 25,
        ]);

        Product::create([
            'category_id' => $teknologi->id,
            'title'       => 'Keyboard Mechanical',
            'description' => 'Keyboard untuk kebutuhan pemograman',
            'price'       => 750000,
            'stock'       => 15,
        ]);

        // 7 data dummy dari Factory -> total 10 produk
        Product::factory()->count(7)->create();
    }
}
