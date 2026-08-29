<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $name = $this->faker->unique()->words(3, true);
        $category = Category::factory();

        return [
            'category_id' => $category,
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . Str::random(4),
            'description' => $this->faker->paragraph(),
            'sku' => strtoupper(Str::random(8)),
            'price' => $this->faker->randomFloat(2, 0.5, 200),
            'compare_price' => null,
            'stock' => $this->faker->numberBetween(0, 200),
            'active' => true,
            'metadata' => null,
        ];
    }
}
