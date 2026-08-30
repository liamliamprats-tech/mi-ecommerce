<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_and_update_and_remove_cart_items()
    {
        $product = Product::factory()->create(['stock' => 10]);

        $resp = $this->postJson('/api/cart/items', ['product_id' => $product->id, 'quantity' => 2]);
        $resp->assertStatus(201)->assertJson(['success' => true]);

        $cartData = $resp->json('data');
        $this->assertArrayHasKey('items', $cartData);

        $itemId = $cartData['items'][0]['id'];

        $update = $this->patchJson('/api/cart/items/' . $itemId, ['quantity' => 3]);
        $update->assertStatus(200)->assertJson(['success' => true]);

        $remove = $this->deleteJson('/api/cart/items/' . $itemId);
        $remove->assertStatus(200)->assertJson(['success' => true]);
    }
}
