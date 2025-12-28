<?php

namespace App\DTOs;

use App\Models\Bank;
use Illuminate\Http\Request;
use Spatie\LaravelData\Attributes\LoadRelation;
use Spatie\LaravelData\Data;

class WebhookDTO extends Data
{
    public int $id;

    #[LoadRelation]
    public ?Bank $bankRelation = null;

    public function __construct(
        public string $bank,

        public ?string $payload = null,

        public ?string $domain = null,

        public ?string $schema = null,
    ) {}

    public function hasEmptyPayload(): bool
    {
        return empty($this->payload);
    }

    public function hasBankRelation(): bool
    {
        return ! empty($this->bankRelation);
    }

    public function getBankRelation(): ?Bank
    {
        return $this->bankRelation;

    }

    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Create WebhookDTO from request.
     */
    public static function fromRequest(Request $request, string $bank): self
    {
        return self::from([
            'bank' => $bank,
            'payload' => $request->getContent(),
            'domain' => $request->getHost(),
            'schema' => $request->getScheme(),
        ]);
    }
}
