<?php

namespace App\DTOs;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

class FailTransactionDTO extends Data
{
    public function __construct(
        #[MapName(SnakeCaseMapper::class)]
        public int $webhookId,
        #[MapName(SnakeCaseMapper::class)]
        public int $bankId,
        // test is can be log text and long text here ?
        public string $payload,
        public string $message,

    ) {}

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
