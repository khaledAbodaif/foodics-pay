<?php

namespace App\Repositories;

use App\Contracts\Repositories\WebhookTransactionLogRepositoryInterface;
use App\DTOs\WebhookDTO;
use App\Models\WebhookTransactionLog;

class WebhookTransactionLogRepository implements WebhookTransactionLogRepositoryInterface
{
    /**
     * Create a log entry.
     */
    public function create(WebhookDTO $webhookDTO, string $message): WebhookTransactionLog
    {
        return WebhookTransactionLog::create([
            'webhook_id' => $webhookDTO->getId(),
            'bank_id' => $webhookDTO->getBankRelation()?->id,
            'message' => $message,
            'payload' => $webhookDTO->payload,
        ]);
    }

    /**
     * Create multiple log entries in bulk.
     *
     * @param  array<array{webhook_id: int, bank_id: int, message: string, payload?: string|null}>  $logs
     */
    public function storeBulk(array $logs): void
    {
        WebhookTransactionLog::insert($logs);
    }
}
