<?php

namespace App\Contracts\Services;

use App\DTOs\WebhookDTO;
use App\Enums\WebhookStatusEnum;

interface WebhookServiceInterface
{
    /**
     * Store webhook request.
     */
    public function storeWebhook(WebhookDTO $webhookDTO): void;

    public function updateProcessWebhookStatus(int $webhookId, WebhookStatusEnum $status, bool $hasError = false): bool;

    public function findOrFail(int $id): WebhookDTO;
}
