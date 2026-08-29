<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_and_show()
    {
        $product = Product::factory()->create(['name' => 'Test product', 'slug' => 'test-product', 'active' => true]);

        $resp = $this->getJson('/api/products');
        $resp->assertStatus(200)->assertJson(['success' => true]);

        $resp2 = $this->getJson('/api/products/test-product');
        $resp2->assertStatus(200)->assertJson(['success' => true]);
    }
}
