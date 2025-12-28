<?php

namespace App\Models;

use App\Enums\WebhookStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Webhook extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'bank',
        'method',
        'domain',
        'schema',
        'status',
        'has_error',
        'payload',
        'processed_at',
        'finalized_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => WebhookStatusEnum::class,
            'has_error' => 'boolean',
            'processed_at' => 'datetime',
            'finalized_at' => 'datetime',
        ];
    }

    /**
     * Get the webhook transaction logs for the webhook.
     *
     * @return HasMany<WebhookTransactionLog>
     */
    public function webhookTransactionLogs(): HasMany
    {
        return $this->hasMany(WebhookTransactionLog::class);
    }

    /**
     * Get the transactions for the webhook.
     *
     * @return HasMany<Transaction>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the bank that owns the webhook.
     *
     * @return BelongsTo<Bank, Webhook>
     */
    public function bankRelation(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'bank', 'key');
    }
}
