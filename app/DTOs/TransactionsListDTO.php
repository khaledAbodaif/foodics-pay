<?php

namespace App\DTOs;

class TransactionsListDTO
{
    public function __construct(
        private array $validTransactions = [],
        private array $failTransactions = [],
    ) {}

    /**
     * Get all valid transactions.
     *
     * @return array<int, ValidTransactionDTO>
     */
    public function getValidTransactions(): array
    {
        return $this->validTransactions;
    }

    /**
     * Get all failed transactions.
     *
     * @return array<int, FailTransactionDTO>
     */
    public function getFailTransactions(): array
    {
        return $this->failTransactions;
    }

    public function isEmpty(): bool
    {
        return empty($this->validTransactions) && empty($this->failTransactions);
    }

    public function count(): int
    {
        return count($this->validTransactions) + count($this->failTransactions);
    }

    public function failedCount(): int
    {
        return count($this->failTransactions);
    }

    /**
     * Get all transactions (valid and failed).
     *
     * @return array<int, ValidTransactionDTO|FailTransactionDTO>
     */
    public function getTransactions(): array
    {
        return array_merge($this->validTransactions, $this->failTransactions);
    }

    public function addValidTransaction(ValidTransactionDTO $transaction): void
    {
        $this->validTransactions[] = $transaction;
    }

    public function addFailTransaction(FailTransactionDTO $transaction): void
    {
        $this->failTransactions[] = $transaction;
    }

    public function hasFailTransaction(): bool
    {
        return ! empty($this->failTransactions);
    }

    public function hasValidTransaction(): bool
    {
        return ! empty($this->validTransactions);
    }

    /**
     * Get valid transactions as array for bulk insert.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getValidTransactionAsArray(): array
    {
        return array_map(
            fn (ValidTransactionDTO $transaction) => $transaction->toArray(),
            $this->validTransactions
        );
    }

    /**
     * Get failed transactions as array for bulk insert.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getFailTransactionAsArray(): array
    {
        return array_map(
            fn (FailTransactionDTO $transaction) => $transaction->toArray(),
            $this->failTransactions
        );
    }
}
