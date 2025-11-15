<?php

namespace Database\Factories;

use App\Models\Entity;
use App\Models\Merchant;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Operation>
 */
class OperationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'merchant_id' => Merchant::factory(),
            'entity_id' => Entity::factory(),
            'product_id' => Product::factory(),
            'total_price' => fake()->randomFloat(2, 10000, 300000),
            'down_payment' => fake()->randomFloat(2, 0, 30000),
            'installment_count' => fake()->numberBetween(1, 12),
            'date_first_installment' => fake()->date(),
            'sale_date' => fake()->date(),
            'payment_method' => fake()->randomElement(["cash","poste","bank"]),
        ];
    }
}
