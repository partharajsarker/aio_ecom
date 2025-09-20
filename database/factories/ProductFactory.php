<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->words(3, true);
        $price = fake()->randomFloat(2, 10, 500);

        return [
            'vendor_id' => Vendor::factory()->active(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->randomNumber(5),
            'description' => fake()->paragraphs(3, true),
            'price' => $price,
            'sale_price' => fake()->boolean(30) ? fake()->randomFloat(2, $price * 0.5, $price * 0.9) : null,
            'sku' => fake()->unique()->bothify('SKU-????-####'),
            'stock' => fake()->numberBetween(0, 100),
            'weight' => fake()->randomFloat(2, 0.1, 10),
            'status' => 'published',
            'attributes' => [
                'color' => fake()->safeColorName(),
                'material' => fake()->randomElement(['Cotton', 'Polyester', 'Wool', 'Silk', 'Leather']),
                'size' => fake()->randomElement(['XS', 'S', 'M', 'L', 'XL', 'XXL']),
            ],
        ];
    }

    /**
     * Create a draft product.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }

    /**
     * Create a pending product.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Create a published product.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }

    /**
     * Create a rejected product.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }
}
