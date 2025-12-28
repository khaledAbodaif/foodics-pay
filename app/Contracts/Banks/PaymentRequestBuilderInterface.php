<?php

namespace App\Contracts\Banks;

use App\DTOs\PaymentRequestDTO;

interface PaymentRequestBuilderInterface
{
    public function setTransferInfo(PaymentRequestDTO $data): self;

    public function setSenderInfo(PaymentRequestDTO $data): self;

    public function setReceiverInfo(PaymentRequestDTO $data): self;

    public function setNotes(?array $notes): self;

    public function setPaymentType(?string $paymentType): self;

    public function setChargeDetails(?string $chargeDetails): self;

    public function getXml(): string;
}
