<?php

namespace Database\Factories;

use App\Models\Bank;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bank>
 */
class BankFactory extends Factory
{
    protected $model = Bank::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company().' Bank',
            'key' => fake()->unique()->slug(),
            'service_class' => \App\Services\Banks\FoodicsBank\FoodicsBankService::class,
        ];
    }

    /**
     * Indicate that the bank is Foodics Bank.
     */
    public function foodics(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Foodics Bank',
            'key' => 'foodics',
            'service_class' => \App\Services\Banks\FoodicsBank\FoodicsBankService::class,
        ]);
    }

    /**
     * Indicate that the bank is Acme Bank.
     */
    public function acme(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Acme Bank',
            'key' => 'acme',
            'service_class' => \App\Services\Banks\AcmeBank\AcmeBankService::class,
        ]);
    }
}

