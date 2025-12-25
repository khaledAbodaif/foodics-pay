<?php

namespace App\Enums;

enum WebhookStatusEnum: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Done = 'done';
    case Failed = 'failed';
    case Partial = 'partial';
}

