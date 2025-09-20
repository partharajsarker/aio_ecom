<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\ShippingMethod;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create vendor users and their vendor profiles
        $vendors = [];
        for ($i = 1; $i <= 3; $i++) {
            $vendorUser = User::factory()->vendor()->create([
                'name' => "Vendor {$i}",
                'email' => "vendor{$i}@example.com",
                'password' => Hash::make('password'),
            ]);

            $vendors[] = Vendor::factory()->active()->create([
                'user_id' => $vendorUser->id,
                'store_name' => "Store {$i}",
                'slug' => "store-{$i}",
            ]);
        }

        // Create customer users
        User::factory()->customer()->count(20)->create();

        // Create categories
        $categories = Category::factory()->count(10)->create();

        // Create subcategories
        Category::factory()->count(10)->create([
            'parent_id' => $categories->random()->id,
        ]);

        // Create products for each vendor
        $products = [];
        foreach ($vendors as $vendor) {
            $vendorProducts = Product::factory()->count(20)->create([
                'vendor_id' => $vendor->id,
                'category_id' => Category::all()->random()->id,
            ]);
            $products = array_merge($products, $vendorProducts->toArray());
        }

        // Create product images
        foreach (Product::all() as $product) {
            // Create main image
            ProductImage::factory()->main()->create([
                'product_id' => $product->id,
                'filename' => 'product-'.$product->id.'-main.jpg',
            ]);

            // Create additional images
            ProductImage::factory()->count(rand(1, 3))->create([
                'product_id' => $product->id,
                'filename' => 'product-'.$product->id.'-'.fake()->randomNumber(3).'.jpg',
            ]);
        }

        // Create orders
        $orders = Order::factory()->count(50)->create();

        // Create order items
        foreach ($orders as $order) {
            $itemCount = rand(1, 5);
            $totalAmount = 0;

            for ($i = 0; $i < $itemCount; $i++) {
                $product = Product::all()->random();
                $qty = rand(1, 3);
                $unitPrice = $product->price;
                $totalPrice = $qty * $unitPrice;
                $totalAmount += $totalPrice;

                OrderItem::factory()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'vendor_id' => $product->vendor_id,
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);
            }

            // Update order total
            $order->update(['total_amount' => $totalAmount]);
        }

        // Create reviews
        Review::factory()->count(100)->create([
            'product_id' => Product::all()->random()->id,
            'user_id' => User::where('role', 'customer')->get()->random()->id,
        ]);

        // Create coupons
        Coupon::create([
            'code' => 'WELCOME10',
            'type' => 'percent',
            'value' => 10,
            'usage_limit' => 100,
            'min_order_amount' => 50,
            'active' => true,
        ]);

        Coupon::create([
            'code' => 'SAVE20',
            'type' => 'fixed',
            'value' => 20,
            'usage_limit' => 50,
            'min_order_amount' => 100,
            'active' => true,
        ]);

        Coupon::create([
            'code' => 'TESTMODE',
            'type' => 'percent',
            'value' => 100,
            'usage_limit' => null,
            'min_order_amount' => 0,
            'active' => true,
        ]);

        // Create shipping methods
        ShippingMethod::create([
            'name' => 'Standard Shipping',
            'description' => 'Standard delivery in 5-7 business days',
            'type' => 'flat',
            'config' => ['rate' => 9.99],
            'active' => true,
        ]);

        ShippingMethod::create([
            'name' => 'Express Shipping',
            'description' => 'Express delivery in 2-3 business days',
            'type' => 'flat',
            'config' => ['rate' => 19.99],
            'active' => true,
        ]);

        ShippingMethod::create([
            'name' => 'Free Shipping',
            'description' => 'Free shipping on orders over $100',
            'type' => 'table',
            'config' => [
                'ranges' => [
                    ['min' => 0, 'max' => 99.99, 'cost' => 9.99],
                    ['min' => 100, 'max' => 999999, 'cost' => 0],
                ],
                'default_rate' => 9.99,
            ],
            'active' => true,
        ]);
    }
}
