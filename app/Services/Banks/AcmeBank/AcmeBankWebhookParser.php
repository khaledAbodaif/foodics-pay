<?php

namespace App\Services\Banks\AcmeBank;

use App\Contracts\Banks\BankWebhookParserInterface;
use App\DTOs\ValidTransactionDTO;
use App\DTOs\WebhookDTO;
use App\Services\Banks\AbstractWebhookParser;

class AcmeBankWebhookParser extends AbstractWebhookParser implements BankWebhookParserInterface
{
    private const MAIN_DELIMITER = '//';

    /**
     * Parse a single transaction line.
     *
     * Format: Amount (two decimals)//Reference//Date
     * Example: 156,50//202506159000001//20250615
     *
     * @throws \Exception
     */
    protected function parseLine(string $line, WebhookDTO $webhookDTO): ValidTransactionDTO
    {
        $parts = explode(self::MAIN_DELIMITER, $line);
        if (count($parts) !== 3) {
            throw new \Exception('Invalid Acme format. Expected: Amount//Reference//Date');
        }

        [$amountStr, $reference, $date] = array_map('trim', $parts);

        $amount = $this->parseAmount($amountStr);

        return new ValidTransactionDTO(
            reference: $reference,
            bankId: $webhookDTO->getBankRelation()->id,
            webhookId: $webhookDTO->id,
            amount: $amount,
            transactionDate: $date,
            metaData: [],
        );
    }
}
