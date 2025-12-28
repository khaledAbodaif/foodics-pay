<?php

namespace Database\Factories;

use App\Enums\WebhookStatusEnum;
use App\Models\Bank;
use App\Models\Webhook;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Webhook>
 */
class WebhookFactory extends Factory
{
    protected $model = Webhook::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bank' => 'foodics',
            'method' => 'POST',
            'domain' => fake()->domainName(),
            'schema' => 'https',
            'status' => WebhookStatusEnum::Pending,
            'has_error' => false,
            'payload' => null,
            'processed_at' => null,
            'finalized_at' => null,
        ];
    }

    /**
     * Indicate that the webhook is for Foodics Bank.
     */
    public function foodics(): static
    {
        return $this->state(fn (array $attributes) => [
            'bank' => 'foodics',
        ]);
    }

    /**
     * Indicate that the webhook is for Acme Bank.
     */
    public function acme(): static
    {
        return $this->state(fn (array $attributes) => [
            'bank' => 'acme',
        ]);
    }

    /**
     * Indicate that the webhook has a payload.
     */
    public function withPayload(string $payload): static
    {
        return $this->state(fn (array $attributes) => [
            'payload' => $payload,
        ]);
    }

    /**
     * Indicate that the webhook is processed.
     */
    public function processed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WebhookStatusEnum::Processing,
            'processed_at' => now(),
        ]);
    }

    /**
     * Indicate that the webhook is done.
     */
    public function done(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WebhookStatusEnum::Done,
            'processed_at' => now(),
            'finalized_at' => now(),
        ]);
    }

    /**
     * Indicate that the webhook has an error.
     */
    public function withError(): static
    {
        return $this->state(fn (array $attributes) => [
            'has_error' => true,
            'status' => WebhookStatusEnum::Failed,
        ]);
    }
}

