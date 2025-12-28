<?php

namespace App\Enums;

enum WebhookStatusEnum: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Done = 'done';
    case Failed = 'failed';
    case Partial = 'partial';

    public function shouldSetFinalizedAt(): bool
    {
        return in_array($this, [self::Done, self::Failed]);
    }

    public function shouldSetProcessedAt(): bool
    {
        return $this === self::Processing;
    }
}
