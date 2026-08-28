<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Alimentos', 'slug' => 'alimentos'],
            ['name' => 'Bebidas', 'slug' => 'bebidas'],
            ['name' => 'Limpieza', 'slug' => 'limpieza'],
        ];

        foreach ($categories as $c) {
            Category::firstOrCreate(['slug' => $c['slug']], $c);
        }
    }
}
