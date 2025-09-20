<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vendor>
 */
class VendorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $storeName = fake()->company();

        return [
            'user_id' => User::factory()->vendor(),
            'store_name' => $storeName,
            'slug' => Str::slug($storeName),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(['pending', 'active', 'suspended']),
            'payout_details' => [
                'account_type' => 'bank',
                'account_number' => fake()->bankAccountNumber(),
                'routing_number' => fake()->randomNumber(9),
            ],
        ];
    }

    /**
     * Create an active vendor.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * Create a pending vendor.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }
}
