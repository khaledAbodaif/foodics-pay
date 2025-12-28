<?php

namespace App\Contracts\Repositories;

use App\Models\Webhook;

interface WebhookRepositoryInterface
{
    /**
     * Create a new webhook record.
     *
     * @param  array<string, mixed>  $webhook
     */
    public function create(array $webhook): Webhook;

    /**
     * Find webhook by ID or throw exception.
     */
    public function findOrFail(int $id): Webhook;

    /**
     * Update webhook with new data.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(int $webhookId, array $data): bool;
}
