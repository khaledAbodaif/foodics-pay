<?php

namespace App\Services\Banks\FoodicsBank;

use App\Contracts\Banks\BankWebhookParserInterface;
use App\Contracts\Services\BankServiceInterface;
use App\DTOs\TransactionsListDTO;
use App\DTOs\WebhookDTO;

readonly class FoodicsBankService implements BankServiceInterface
{
    public function __construct(
        private BankWebhookParserInterface $parser
    ) {}

    public function parsWebhook(WebhookDTO $webhook): TransactionsListDTO
    {
        return $this->parser->parse($webhook);
    }
}
