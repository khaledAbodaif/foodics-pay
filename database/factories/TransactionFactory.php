<?php

namespace Database\Factories;

use App\Models\Bank;
use App\Models\Transaction;
use App\Models\Webhook;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $amount = fake()->randomFloat(2, 1, 10000);
        $date = fake()->date('Ymd');

        return [
            'uuid' => (string) Str::uuid(),
            'bank_id' => Bank::factory(),
            'webhook_id' => Webhook::factory(),
            'reference' => fake()->unique()->numerify('20250615########'),
            'amount' => $amount,
            'transaction_date' => $date,
            'amount_in_minors' => (int) round($amount * 100),
            'meta_data' => [
                'note' => fake()->sentence(),
                'internal_reference' => fake()->bothify('??####??'),
            ],
        ];
    }
}

