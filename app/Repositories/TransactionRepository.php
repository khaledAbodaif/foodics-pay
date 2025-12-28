<?php

namespace App\Repositories;

use App\Contracts\Repositories\TransactionRepositoryInterface;
use App\Models\Transaction;

class TransactionRepository implements TransactionRepositoryInterface
{
    /**
     * Store multiple transactions in bulk.
     *
     * @param  array<int, array<string, mixed>>  $transactions
     */
    public function storeBulk(array $transactions): void
    {
        Transaction::insertOrIgnore($transactions);
    }
}
