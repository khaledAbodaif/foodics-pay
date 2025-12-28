<?php

namespace App\DTOs;

use Illuminate\Support\Str;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

class ValidTransactionDTO extends Data
{
    public string $uuid;

    // amount in minors (cents)
    #[MapName(SnakeCaseMapper::class)]
    public int $amountInMinors;

    public function __construct(
        #[Required]
        #[Max(255)]
        public string $reference,

        #[MapName(SnakeCaseMapper::class)]
        public int $bankId,

        #[MapName(SnakeCaseMapper::class)]
        public int $webhookId,

        #[Required]
        #[Min(0.01)]
        public float $amount,

        #[Required]
        #[MapName(SnakeCaseMapper::class)]
        public string $transactionDate,

        #[MapName(SnakeCaseMapper::class)]
        public array $metaData = [],

    ) {
        $this->uuid = $uuid ?? (string) Str::uuid();
        $this->amountInMinors = (int) round($this->amount * 100);

    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'meta_data' => json_encode($this->metaData),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
