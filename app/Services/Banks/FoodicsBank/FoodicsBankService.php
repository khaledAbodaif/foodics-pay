<?php

namespace App\Services\Banks\FoodicsBank;

use App\Contracts\Banks\BankServiceInterface;
use App\Contracts\Banks\BankWebhookParserInterface;
use App\Contracts\Banks\PaymentRequestBuilderInterface;
use App\DTOs\PaymentRequestDTO;
use App\DTOs\TransactionsListDTO;
use App\DTOs\WebhookDTO;

readonly class FoodicsBankService implements BankServiceInterface
{
    public function __construct(
        private BankWebhookParserInterface $parser,
        private PaymentRequestBuilderInterface $xmlBuilder
    ) {}

    public function parsWebhook(WebhookDTO $webhook): TransactionsListDTO
    {
        return $this->parser->parse($webhook);
    }

    /**
     * Generate XML for payment request.
     */
    public function generatePaymentXml(PaymentRequestDTO $paymentRequestDTO): string
    {
        return $this->xmlBuilder
            ->setTransferInfo($paymentRequestDTO)
            ->setSenderInfo($paymentRequestDTO)
            ->setReceiverInfo($paymentRequestDTO)
            ->setNotes($paymentRequestDTO->notes)
            ->setPaymentType($paymentRequestDTO->paymentType)
            ->setChargeDetails($paymentRequestDTO->chargeDetails)
            ->getXml();
    }
}
