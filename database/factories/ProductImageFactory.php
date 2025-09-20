<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductImage>
 */
class ProductImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'filename' => fake()->image(storage_path('app/public/products'), 640, 480, null, false),
            'position' => fake()->numberBetween(0, 5),
            'is_main' => false,
        ];
    }

    /**
     * Create a main image.
     */
    public function main(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_main' => true,
            'position' => 0,
        ]);
    }
}
