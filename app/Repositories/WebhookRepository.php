<?php

namespace App\Repositories;

use App\Contracts\Repositories\WebhookRepositoryInterface;
use App\Models\Webhook;

class WebhookRepository implements WebhookRepositoryInterface
{
    /**
     * Create a new webhook record.
     *
     * @param  array<string, mixed>  $webhook
     */
    public function create(array $webhook): Webhook
    {
        return Webhook::create($webhook);
    }

    /**
     * Find webhook by ID or throw exception.
     */
    public function findOrFail(int $id): Webhook
    {
        return Webhook::with('bankRelation')->where('id', $id)->firstOrFail();
    }

    /**
     * Update webhook with new data.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(int $webhookId, array $data): bool
    {

        return Webhook::where('id', $webhookId)->update($data);

    }
}
