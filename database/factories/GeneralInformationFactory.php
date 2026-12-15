<?php

namespace Database\Factories;

use App\Models\GeneralInformation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GeneralInformation>
 */
class GeneralInformationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_orid' => fake()->numberBetween(1, 9000),
            'code' => 'Ms'.fake()->unique()->numberBetween(1, 999).'-1',
            'main_expense' => fake()->words(3, true),
            'sub_expense' => fake()->words(2, true),
            'address' => fake()->optional()->address(),
            'account_name' => fake()->optional()->words(2, true),
            'source_created_at' => null,
            'bind_product' => null,
            'mobile' => null,
            'type' => fake()->randomElement(['Cash', 'Loan', 'Bank']),
            'is_active' => true,
        ];
    }
}
