<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_checkout(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->published()->create();

        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $response = $this->actingAs($user)->get('/checkout');

        $response->assertStatus(200);
    }

    public function test_guest_cannot_access_checkout(): void
    {
        $response = $this->get('/checkout');

        $response->assertRedirect('/login');
    }

    public function test_empty_cart_redirects_from_checkout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/checkout');

        $response->assertRedirect('/cart');
        $response->assertSessionHas('error');
    }

    public function test_successful_checkout_creates_order(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->published()->create(['stock' => 10]);
        $shippingMethod = ShippingMethod::factory()->create();

        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price_snapshot' => $product->price,
        ]);

        $response = $this->actingAs($user)->post('/checkout', [
            'shipping_name' => 'John Doe',
            'shipping_address' => '123 Main St',
            'shipping_city' => 'Anytown',
            'shipping_state' => 'State',
            'shipping_zip' => '12345',
            'shipping_country' => 'Country',
            'billing_same' => true,
            'shipping_method_id' => $shippingMethod->id,
            'payment_method' => 'manual',
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $order = Order::where('user_id', $user->id)->first();
        $response->assertRedirect("/orders/{$order->id}");
    }

    public function test_checkout_reduces_product_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->published()->create(['stock' => 10]);
        $shippingMethod = ShippingMethod::factory()->create();

        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'price_snapshot' => $product->price,
        ]);

        $this->actingAs($user)->post('/checkout', [
            'shipping_name' => 'John Doe',
            'shipping_address' => '123 Main St',
            'shipping_city' => 'Anytown',
            'shipping_state' => 'State',
            'shipping_zip' => '12345',
            'shipping_country' => 'Country',
            'billing_same' => true,
            'shipping_method_id' => $shippingMethod->id,
            'payment_method' => 'manual',
        ]);

        $product->refresh();
        $this->assertEquals(7, $product->stock);
    }

    public function test_checkout_clears_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->published()->create(['stock' => 10]);
        $shippingMethod = ShippingMethod::factory()->create();

        $cartItem = CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->actingAs($user)->post('/checkout', [
            'shipping_name' => 'John Doe',
            'shipping_address' => '123 Main St',
            'shipping_city' => 'Anytown',
            'shipping_state' => 'State',
            'shipping_zip' => '12345',
            'shipping_country' => 'Country',
            'billing_same' => true,
            'shipping_method_id' => $shippingMethod->id,
            'payment_method' => 'manual',
        ]);

        $this->assertDatabaseMissing('cart_items', [
            'id' => $cartItem->id,
        ]);
    }

    public function test_checkout_creates_order_items(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->published()->create(['stock' => 10]);
        $shippingMethod = ShippingMethod::factory()->create();

        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price_snapshot' => $product->price,
        ]);

        $this->actingAs($user)->post('/checkout', [
            'shipping_name' => 'John Doe',
            'shipping_address' => '123 Main St',
            'shipping_city' => 'Anytown',
            'shipping_state' => 'State',
            'shipping_zip' => '12345',
            'shipping_country' => 'Country',
            'billing_same' => true,
            'shipping_method_id' => $shippingMethod->id,
            'payment_method' => 'manual',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'qty' => 2,
            'unit_price' => $product->price,
        ]);
    }
}
