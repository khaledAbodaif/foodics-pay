<?php

namespace App\Contracts\Repositories;

interface TransactionRepositoryInterface
{
    /**
     * Store multiple transactions in bulk.
     *
     * @param  array<int, array<string, mixed>>  $transactions
     */
    public function storeBulk(array $transactions): void;
}
