<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_products_are_visible_on_shop(): void
    {
        $product = Product::factory()->published()->create();

        $response = $this->get('/shop');

        $response->assertStatus(200);
        $response->assertSee($product->title);
    }

    public function test_pending_products_are_not_visible_on_shop(): void
    {
        $product = Product::factory()->pending()->create();

        $response = $this->get('/shop');

        $response->assertStatus(200);
        $response->assertDontSee($product->title);
    }

    public function test_vendor_can_create_product(): void
    {
        $user = User::factory()->vendor()->create();
        $vendor = Vendor::factory()->create(['user_id' => $user->id]);
        $category = Category::factory()->create();

        Storage::fake('public');

        $response = $this->actingAs($user)->post('/vendor/products', [
            'title' => 'Test Product',
            'description' => 'Test Description',
            'category_id' => $category->id,
            'price' => 99.99,
            'sku' => 'TEST-SKU-001',
            'stock' => 10,
            'weight' => 1.5,
            'images' => [
                UploadedFile::fake()->image('product1.jpg'),
                UploadedFile::fake()->image('product2.jpg'),
            ],
        ]);

        $response->assertRedirect('/vendor/products');
        $this->assertDatabaseHas('products', [
            'title' => 'Test Product',
            'vendor_id' => $vendor->id,
            'status' => 'pending',
        ]);
    }

    public function test_vendor_cannot_edit_other_vendor_product(): void
    {
        $vendor1 = User::factory()->vendor()->create();
        $vendor1Profile = Vendor::factory()->create(['user_id' => $vendor1->id]);

        $vendor2 = User::factory()->vendor()->create();
        $vendor2Profile = Vendor::factory()->create(['user_id' => $vendor2->id]);

        $product = Product::factory()->create(['vendor_id' => $vendor2Profile->id]);

        $response = $this->actingAs($vendor1)->get("/vendor/products/{$product->id}/edit");

        $response->assertStatus(403);
    }

    public function test_admin_can_approve_product(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->pending()->create();

        $response = $this->actingAs($admin)->patch("/admin/products/{$product->id}/approve");

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'published',
        ]);
    }

    public function test_customer_cannot_approve_product(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->pending()->create();

        $response = $this->actingAs($customer)->patch("/admin/products/{$product->id}/approve");

        $response->assertStatus(403);
    }

    public function test_product_search_works(): void
    {
        $product1 = Product::factory()->published()->create(['title' => 'Red Shoes']);
        $product2 = Product::factory()->published()->create(['title' => 'Blue Hat']);

        $response = $this->get('/shop?search=Red');

        $response->assertStatus(200);
        $response->assertSee('Red Shoes');
        $response->assertDontSee('Blue Hat');
    }

    public function test_product_category_filter_works(): void
    {
        $category1 = Category::factory()->create(['slug' => 'shoes']);
        $category2 = Category::factory()->create(['slug' => 'hats']);

        $product1 = Product::factory()->published()->create(['category_id' => $category1->id]);
        $product2 = Product::factory()->published()->create(['category_id' => $category2->id]);

        $response = $this->get('/shop?category=shoes');

        $response->assertStatus(200);
        $response->assertSee($product1->title);
        $response->assertDontSee($product2->title);
    }
}
