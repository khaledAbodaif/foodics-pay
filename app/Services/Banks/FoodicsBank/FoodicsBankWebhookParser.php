<?php

namespace App\Services\Banks\FoodicsBank;

use App\Contracts\Banks\BankWebhookParserInterface;
use App\DTOs\ValidTransactionDTO;
use App\DTOs\WebhookDTO;
use App\Services\Banks\AbstractWebhookParser;

class FoodicsBankWebhookParser extends AbstractWebhookParser implements BankWebhookParserInterface
{
    private const MAIN_DELIMITER = '#';

    private const KV_DELIMITER = '/';

    /**
     * Parse a single transaction line.
     *
     * @throws \Exception
     */
    protected function parseLine(string $line, WebhookDTO $webhookDTO): ValidTransactionDTO
    {
        $parts = explode(self::MAIN_DELIMITER, $line);
        if (count($parts) < 3) {
            throw new \Exception('Invalid Foodics format');
        }

        [$dateAndAmount, $reference, $keyValuePairs] = $parts;

        [$date, $amount] = $this->extractDateAndAmount($dateAndAmount);
        $metadata = $this->extractKeyValuePairs($keyValuePairs);

        return new ValidTransactionDTO(
            reference: $reference,
            bankId: $webhookDTO->getBankRelation()->id,
            webhookId: $webhookDTO->id,
            amount: $amount,
            transactionDate: $date,
            metaData: $metadata,
        );
    }

    /**
     * Extract date and amount from a formatted string.
     *
     * @return array{0: string, 1: string}
     *
     * @throws \InvalidArgumentException
     */
    private function extractDateAndAmount(string $part): array
    {
        $parts = explode(',', $part);

        if (count($parts) !== 2) {
            throw new \InvalidArgumentException(
                "Invalid date/amount format. Expected 'YYYYMMDD,AMOUNT'"
            );
        }

        $amountString = trim($parts[1]);

        $amount = $this->parseAmount($amountString);

        return [trim($parts[0]), $amount];
    }

    /**
     * Extract key-value pairs from a delimited string.
     *
     * @param  string  $keyValueString
     * @return array<string, string>
     *
     * @throws \InvalidArgumentException
     */
    private function extractKeyValuePairs(string $kvString): array
    {
        if (empty($kvString)) {
            return [];
        }

        $parts = explode(self::KV_DELIMITER, trim($kvString));

        if (count($parts) % 2 !== 0) {
            throw new \InvalidArgumentException('Invalid meta format');
        }

        $result = [];
        for ($i = 0; $i < count($parts); $i += 2) {
            $key = trim($parts[$i]);
            $value = trim($parts[$i + 1]);

            if ($key === '' || $value === '') {
                continue;
            }

            $result[$key] = $value;
        }

        return $result;
    }
}
