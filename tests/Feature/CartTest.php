<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_product_to_cart(): void
    {
        $product = Product::factory()->published()->create(['stock' => 10]);

        $response = $this->post('/cart', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_authenticated_user_can_add_product_to_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->published()->create(['stock' => 10]);

        $response = $this->actingAs($user)->post('/cart', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_cannot_add_more_than_stock_to_cart(): void
    {
        $product = Product::factory()->published()->create(['stock' => 5]);

        $response = $this->post('/cart', [
            'product_id' => $product->id,
            'quantity' => 10,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_can_update_cart_item_quantity(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->published()->create(['stock' => 10]);

        $cartItem = CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response = $this->actingAs($user)->put("/cart/{$cartItem->id}", [
            'quantity' => 3,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 3,
        ]);
    }

    public function test_can_remove_item_from_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->published()->create();

        $cartItem = CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $response = $this->actingAs($user)->delete("/cart/{$cartItem->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('cart_items', [
            'id' => $cartItem->id,
        ]);
    }

    public function test_cannot_update_other_user_cart_item(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $product = Product::factory()->published()->create();

        $cartItem = CartItem::factory()->create([
            'user_id' => $user2->id,
            'product_id' => $product->id,
        ]);

        $response = $this->actingAs($user1)->put("/cart/{$cartItem->id}", [
            'quantity' => 5,
        ]);

        $response->assertStatus(403);
    }

    public function test_cart_shows_correct_total(): void
    {
        $user = User::factory()->create();
        $product1 = Product::factory()->published()->create(['price' => 10.00]);
        $product2 = Product::factory()->published()->create(['price' => 15.00]);

        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product1->id,
            'quantity' => 2,
            'price_snapshot' => 10.00,
        ]);

        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product2->id,
            'quantity' => 1,
            'price_snapshot' => 15.00,
        ]);

        $response = $this->actingAs($user)->get('/cart');

        $response->assertStatus(200);
        // Total should be (2 * 10.00) + (1 * 15.00) = 35.00
        $response->assertSee('35.00');
    }
}
