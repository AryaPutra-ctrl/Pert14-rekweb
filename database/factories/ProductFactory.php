<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            // ambil kategori acak yang sudah ada; buat baru jika tabel masih kosong
            'category_id' => Category::query()->inRandomOrder()->value('id')
                ?? Category::factory(),
            'title'       => ucwords(fake()->unique()->words(3, true)),
            'description' => fake()->sentence(8),
            'price'       => fake()->numberBetween(10, 5000) * 1000,
            'stock'       => fake()->numberBetween(0, 50),
        ];
    }
}
