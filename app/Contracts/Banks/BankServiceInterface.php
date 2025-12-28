<?php

namespace App\Contracts\Banks;

use App\DTOs\PaymentRequestDTO;
use App\DTOs\TransactionsListDTO;
use App\DTOs\WebhookDTO;

interface BankServiceInterface
{
    /**
     * Parse webhook payload and extract transactions.
     */
    public function parsWebhook(WebhookDTO $webhook): TransactionsListDTO;

    /**
     * Generate XML for payment request.
     */
    public function generatePaymentXml(PaymentRequestDTO $paymentRequestDTO): string;
}
