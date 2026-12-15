<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
        return [
            'product_code' => 'Pr'.fake()->unique()->numberBetween(100, 9999).'-1',
            'barcode' => fake()->unique()->numerify('########'),
            'brand' => fake()->company(),
            'brand_info' => fake()->words(3, true),
            'product_class' => null,
            'sell_rate' => 0,
            'p_case' => 0,
            'unit' => 'Pcs',
            'sd_rate' => 0,
            'in_val' => 0,
            'vat' => null,
            'is_active' => true,
        ];
    }
}
