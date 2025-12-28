<?php

namespace App\Services\Banks;

use App\Contracts\Banks\PaymentRequestBuilderInterface;
use App\DTOs\PaymentRequestDTO;
use SimpleXMLElement;

class XmlPaymentRequestBuilder implements PaymentRequestBuilderInterface
{
    private SimpleXMLElement $xml;

    public function __construct()
    {
        $this->xml = new SimpleXMLElement('<?xml version="1.0" encoding="utf-8"?><PaymentRequestMessage/>');
    }

    public function setTransferInfo(PaymentRequestDTO $data): self
    {
        $info = $this->xml->addChild('TransferInfo');
        $info->addChild('Reference', $data->reference);
        $info->addChild('Date', $data->date);
        $info->addChild('Amount', number_format($data->amount, 2, '.', ''));
        $info->addChild('Currency', $data->currency);

        return $this;
    }

    public function setSenderInfo(PaymentRequestDTO $data): self
    {
        $this->xml->addChild('SenderInfo')
            ->addChild('AccountNumber', $data->senderAccountNumber);

        return $this;
    }

    public function setReceiverInfo(PaymentRequestDTO $data): self
    {
        $receiver = $this->xml->addChild('ReceiverInfo');
        $receiver->addChild('BankCode', $data->receiverBankCode);
        $receiver->addChild('AccountNumber', $data->receiverAccountNumber);
        $receiver->addChild('BeneficiaryName', $data->beneficiaryName);

        return $this;
    }

    public function setNotes(?array $notes): self
    {
        if (! empty($notes)) {
            $notesElement = $this->xml->addChild('Notes');
            foreach ($notes as $note) {
                $notesElement->addChild('Note', $note);
            }
        }

        return $this;
    }

    public function setPaymentType(?string $paymentType): self
    {
        if ($paymentType !== 99) {
            $this->xml->addChild('PaymentType', $paymentType);
        }

        return $this;
    }

    public function setChargeDetails(?string $chargeDetails): self
    {
        if (strtoupper($chargeDetails) !== 'SHA') {
            $this->xml->addChild('ChargeDetails', $chargeDetails);
        }

        return $this;
    }

    public function getXml(): string
    {
        return $this->xml->asXML();
    }
}
