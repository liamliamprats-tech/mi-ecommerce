<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Category::first();
        if (!$cat) return;

        $products = [
            ['name' => 'Leche 1L', 'slug' => 'leche-1l', 'price' => 1.50, 'stock' => 50],
            ['name' => 'Pan integral', 'slug' => 'pan-integral', 'price' => 0.80, 'stock' => 100],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(['slug' => $p['slug']], array_merge($p, ['category_id' => $cat->id, 'description' => null]));
        }
    }
}
