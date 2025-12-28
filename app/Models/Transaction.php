<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'bank_id',
        'webhook_id',
        'reference',
        'amount',
        'transaction_date',
        'amount_in_minors',
        'meta_data',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'amount_in_minors' => 'integer',
            'meta_data' => 'json',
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
