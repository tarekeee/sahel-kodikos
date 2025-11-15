<?php

namespace Database\Factories;

use App\Models\Merchant;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        $categories = ['Electronics', 'Clothing', 'Books', 'Home & Kitchen'];
        return [
            'merchant_id' => Merchant::factory(),
            'name' => fake()->sentence(),
            'category' => fake()->randomElement($categories),
            'price' => fake()->randomFloat(2, 1000, 200000),
        ];
    }
}
