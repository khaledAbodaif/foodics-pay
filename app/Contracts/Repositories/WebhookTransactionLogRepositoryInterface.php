<?php

namespace App\Contracts\Repositories;

use App\DTOs\WebhookDTO;
use App\Models\WebhookTransactionLog;

interface WebhookTransactionLogRepositoryInterface
{
    /**
     * Create a log entry.
     */
    public function create(WebhookDTO $webhookDTO, string $message): WebhookTransactionLog;

    /**
     * Create multiple log entries in bulk.
     *
     * @param  array<array{webhook_id: int, bank_id: int, message: string, payload?: string|null}>  $logs
     */
    public function storeBulk(array $logs): void;
}
