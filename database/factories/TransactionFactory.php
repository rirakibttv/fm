<?php

namespace Database\Factories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'transaction_no' => 'TX-'.fake()->unique()->numerify('######'),
            'type' => 'sale',
            'transaction_date' => fake()->date(),
            'payment_method' => 'Cash',
            'subtotal' => 100,
            'total_amount' => 100,
            'paid_amount' => 100,
            'balance_amount' => 0,
        ];
    }
}
