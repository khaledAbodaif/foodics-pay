<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'bank_id',
        'reference',
        'internal_reference',
        'amount',
        'currency',
        'transaction_date',
        'amount_in_minors',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'amount' => 'decimal:2',
            'amount_in_minors' => 'integer',
            'metadata' => 'json',
        ];
    }

    /**
     * Get the bank that owns the transaction.
     *
     * @return BelongsTo<Bank, Transaction>
     */
    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    /**
     * Get the webhook that owns the transaction.
     *
     * @return BelongsTo<Webhook, Transaction>
     */
    public function webhook(): BelongsTo
    {
        return $this->belongsTo(Webhook::class);
    }
}
