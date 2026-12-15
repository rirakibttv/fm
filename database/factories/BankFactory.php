<?php

namespace Database\Factories;

use App\Models\Bank;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bank>
 */
class BankFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bank_name' => fake()->company().' Bank',
            'account_number' => fake()->numerify('################'),
            'routing_number' => fake()->numerify('#########'),
            'account_name' => fake()->company(),
            'mobile_number' => fake()->numerify('01#########'),
            'is_active' => true,
            'address' => fake()->address(),
            'type' => 'CD',
            'opening_balance' => 0,
        ];
    }
}
