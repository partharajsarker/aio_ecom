<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ShippingMethod>
 */
class ShippingMethodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true).' Shipping',
            'description' => fake()->sentence(),
            'type' => 'flat',
            'config' => [
                'rate' => fake()->randomFloat(2, 5, 20),
            ],
            'active' => true,
        ];
    }

    /**
     * Create a weight-based shipping method.
     */
    public function weight(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'weight',
            'config' => [
                'rate_per_kg' => fake()->randomFloat(2, 1, 5),
            ],
        ]);
    }

    /**
     * Create a table-based shipping method.
     */
    public function table(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'table',
            'config' => [
                'ranges' => [
                    ['min' => 0, 'max' => 50, 'cost' => 9.99],
                    ['min' => 50, 'max' => 100, 'cost' => 5.99],
                    ['min' => 100, 'max' => 999999, 'cost' => 0],
                ],
                'default_rate' => 9.99,
            ],
        ]);
    }
}
