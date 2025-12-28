<?php

namespace Tests\Unit\Services;

use App\Contracts\Repositories\TransactionRepositoryInterface;
use App\Contracts\Repositories\WebhookTransactionLogRepositoryInterface;
use App\Contracts\Services\WebhookServiceInterface;
use App\DTOs\PaymentRequestDTO;
use App\Models\Bank;
use App\Services\WalletService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Tests\TestCase;

class WalletServiceSendMoneyTest extends TestCase
{
    private WalletService $walletService;

    private WebhookServiceInterface $webhookService;

    private WebhookTransactionLogRepositoryInterface $webhookTransactionLogRepository;

    private TransactionRepositoryInterface $transactionRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->webhookService = $this->createMock(WebhookServiceInterface::class);
        $this->webhookTransactionLogRepository = $this->createMock(WebhookTransactionLogRepositoryInterface::class);
        $this->transactionRepository = $this->createMock(TransactionRepositoryInterface::class);

        $this->walletService = new WalletService(
            $this->webhookService,
            $this->webhookTransactionLogRepository,
            $this->transactionRepository
        );
    }

    private function createPaymentRequestDTO(): PaymentRequestDTO
    {
        return PaymentRequestDTO::from([
            'reference' => 'PAY-2025-001',
            'amount' => 156.50,
            'currency' => 'SAR',
            'senderAccountNumber' => '1234567890',
            'receiverBankCode' => 'ACME',
            'receiverAccountNumber' => '9876543210',
            'beneficiaryName' => 'John Doe',
            'notes' => ['Payment for invoice 123'],
            'paymentType' => '1',
            'chargeDetails' => 'SHA',
        ]);
    }

    public function test_send_money_returns_xml_for_valid_bank(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $paymentRequestDTO = $this->createPaymentRequestDTO();

        $xml = $this->walletService->sendMoney($paymentRequestDTO, 'foodics');

        $this->assertStringContainsString('<?xml', $xml);
        $this->assertStringContainsString('PaymentRequestMessage', $xml);
        $this->assertStringContainsString('PAY-2025-001', $xml);
        $this->assertStringContainsString('156.50', $xml);
    }

    public function test_send_money_works_with_acme_bank(): void
    {
        $bank = Bank::factory()->acme()->create();
        $paymentRequestDTO = $this->createPaymentRequestDTO();

        $xml = $this->walletService->sendMoney($paymentRequestDTO, 'acme');

        $this->assertStringContainsString('<?xml', $xml);
        $this->assertStringContainsString('PaymentRequestMessage', $xml);
    }

    public function test_send_money_throws_exception_when_bank_not_found(): void
    {
        $paymentRequestDTO = $this->createPaymentRequestDTO();

        $this->expectException(ModelNotFoundException::class);

        $this->walletService->sendMoney($paymentRequestDTO, 'nonexistent');
    }

    public function test_send_money_includes_all_payment_fields_in_xml(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $paymentRequestDTO = $this->createPaymentRequestDTO();

        $xml = $this->walletService->sendMoney($paymentRequestDTO, 'foodics');

        $this->assertStringContainsString('<Reference>PAY-2025-001</Reference>', $xml);
        $this->assertStringContainsString('<Amount>156.50</Amount>', $xml);
        $this->assertStringContainsString('<Currency>SAR</Currency>', $xml);
        $this->assertStringContainsString('<AccountNumber>1234567890</AccountNumber>', $xml);
        $this->assertStringContainsString('<BankCode>ACME</BankCode>', $xml);
        $this->assertStringContainsString('<BeneficiaryName>John Doe</BeneficiaryName>', $xml);
    }

    public function test_send_money_includes_notes_in_xml(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $paymentRequestDTO = $this->createPaymentRequestDTO();

        $xml = $this->walletService->sendMoney($paymentRequestDTO, 'foodics');

        $this->assertStringContainsString('<Notes>', $xml);
        $this->assertStringContainsString('<Note>Payment for invoice 123</Note>', $xml);
    }

    public function test_send_money_handles_empty_notes(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $paymentRequestDTO = PaymentRequestDTO::from([
            'reference' => 'PAY-2025-001',
            'amount' => 156.50,
            'currency' => 'SAR',
            'senderAccountNumber' => '1234567890',
            'receiverBankCode' => 'ACME',
            'receiverAccountNumber' => '9876543210',
            'beneficiaryName' => 'John Doe',
            'paymentType' => '1',
            'chargeDetails' => 'SHA',
        ]);

        $xml = $this->walletService->sendMoney($paymentRequestDTO, 'foodics');

        $this->assertStringContainsString('<?xml', $xml);
        $this->assertStringNotContainsString('<Notes>', $xml);
    }

    public function test_send_money_throws_exception_when_bank_service_class_not_found(): void
    {
        $bank = Bank::factory()->create([
            'key' => 'invalid',
            'name' => 'Invalid Bank',
            'service_class' => 'App\Services\Banks\NonExistentService',
        ]);

        $paymentRequestDTO = $this->createPaymentRequestDTO();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Service class App\Services\Banks\NonExistentService does not exist.');

        $this->walletService->sendMoney($paymentRequestDTO, 'invalid');
    }

    public function test_send_money_throws_exception_when_service_does_not_implement_interface(): void
    {
        $bank = Bank::factory()->create([
            'key' => 'invalid',
            'name' => 'Invalid Bank',
            'service_class' => \stdClass::class,
        ]);

        $paymentRequestDTO = $this->createPaymentRequestDTO();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('must implement BankServiceInterface');

        $this->walletService->sendMoney($paymentRequestDTO, 'invalid');
    }
}
