<?php

namespace App\Contracts\Services;

use App\DTOs\PaymentRequestDTO;
use App\DTOs\WebhookDTO;

interface WalletServiceInterface
{
    /**
     * Process incoming webhook and handle transactions.
     *
     * @throws \Exception
     */
    public function receiveMoney(WebhookDTO $webhookDTO): void;

    /**
     * Send money by generating payment XML and processing the request.
     *
     * @throws \Exception
     */
    public function sendMoney(PaymentRequestDTO $paymentRequestDTO, string $bank): string;
}
