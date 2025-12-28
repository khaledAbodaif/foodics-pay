<?php

namespace App\Contracts\Services;

use App\DTOs\WebhookDTO;

interface WalletServiceInterface
{
    /**
     * Process incoming webhook and handle transactions.
     *
     * @throws \Exception
     */
    public function receiveMoney(WebhookDTO $webhookDTO): void;
}
