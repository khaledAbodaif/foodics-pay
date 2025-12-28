<?php

namespace App\DTOs;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class PaymentRequestDTO extends Data
{
    public function __construct(
        #[Required]
        #[Max(255)]
        public string $reference,

        #[Required]
        #[Min(0.01)]
        public float $amount,

        #[Required]
        #[Max(3)]
        public string $currency,

        #[Required]
        #[Max(255)]
        public string $senderAccountNumber,

        #[Required]
        #[Max(50)]
        public string $receiverBankCode,

        #[Required]
        #[Max(255)]
        public string $receiverAccountNumber,

        #[Required]
        #[Max(255)]
        public string $beneficiaryName,

        /**
         * @var array<int, string>
         */
        public array $notes = [],

        public ?string $paymentType = null,

        public ?string $chargeDetails = null,

        public ?string $date = null,
    ) {
        $this->date = $date ?? now()->format('Y-m-d H:i:sP');
    }
}
