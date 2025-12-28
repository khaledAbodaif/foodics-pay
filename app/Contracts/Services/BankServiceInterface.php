<?php

namespace App\Contracts\Services;

use App\DTOs\TransactionsListDTO;
use App\DTOs\WebhookDTO;
use App\Models\Webhook;

interface BankServiceInterface
{
    /**
     * Parse webhook payload and extract transactions.
     */
    public function parsWebhook(WebhookDTO $webhook): TransactionsListDTO;
}
