<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebhookTransactionLog extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'webhook_id',
        'bank_id',
        'message',
        'payload',
    ];

    /**
     * Get the webhook that owns the log.
     *
     * @return BelongsTo<Webhook, WebhookTransactionLog>
     */
    public function webhook(): BelongsTo
    {
        return $this->belongsTo(Webhook::class);
    }

    /**
     * Get the bank that owns the log.
     *
     * @return BelongsTo<Bank, WebhookTransactionLog>
     */
    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }
}
