<?php

namespace App\Contracts\Banks;

use App\DTOs\TransactionsListDTO;
use App\DTOs\WebhookDTO;

interface BankWebhookParserInterface
{
    /**
     * Parse webhook payload and extract transactions.
     */
    public function parse(WebhookDTO $webhookDTO): TransactionsListDTO;
}
