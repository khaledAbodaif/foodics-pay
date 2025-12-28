<?php

namespace App\Services\Banks;

use App\DTOs\FailTransactionDTO;
use App\DTOs\TransactionsListDTO;
use App\DTOs\ValidTransactionDTO;
use App\DTOs\WebhookDTO;

abstract class AbstractWebhookParser
{
    public function __construct(
        private readonly TransactionsListDTO $transactionsList
    ) {}

    public function parse(WebhookDTO $webhookDTO): TransactionsListDTO
    {
        $lines = array_filter(explode(PHP_EOL, $webhookDTO->payload));

        foreach ($lines as $line) {
            if (empty(trim($line))) {
                continue;
            }
            try {
                $this->transactionsList->addValidTransaction($this->parseLine($line, $webhookDTO));

            } catch (\Throwable $e) {
                $this->transactionsList->addFailTransaction(new FailTransactionDTO(
                    webhookId: $webhookDTO->id,
                    bankId: $webhookDTO->getBankRelation()->id,
                    payload: $line,
                    message: $e->getMessage()
                ));
            }
        }

        return $this->transactionsList;
    }

    abstract protected function parseLine(string $line, WebhookDTO $webhookDTO): ValidTransactionDTO;

    /**
     * Parse amount ensuring 2 decimal places.
     *
     * Acme format uses comma as decimal separator (e.g., 156,50)
     *
     * @throws \InvalidArgumentException
     */
    protected function parseAmount(string $amount): float
    {
        // Replace comma with dot for parsing
        $normalizedAmount = str_replace(',', '.', $amount);

        if (! is_numeric($normalizedAmount)) {
            throw new \InvalidArgumentException(
                "Invalid amount format: {$amount}"
            );
        }

        return number_format((float) $amount, 2, '.', '');

    }
}
