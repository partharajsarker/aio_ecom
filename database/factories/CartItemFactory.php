<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CartItem>
 */
class CartItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $product = Product::factory()->create();

        return [
            'user_id' => User::factory(),
            'session_id' => null,
            'product_id' => $product->id,
            'variant_id' => null,
            'quantity' => fake()->numberBetween(1, 5),
            'price_snapshot' => $product->price,
        ];
    }

    /**
     * Create a cart item for a session (guest user).
     */
    public function forSession(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
            'session_id' => fake()->uuid(),
        ]);
    }
}
