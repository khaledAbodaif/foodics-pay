<?php

namespace Tests\Feature;

use App\Models\Bank;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    private function getValidPaymentData(): array
    {
        return [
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
        ];
    }

    public function test_payment_endpoint_returns_success_with_valid_data(): void
    {
        Bank::factory()->foodics()->create();

        $response = $this->postJson('/api/v1/payments/foodics', $this->getValidPaymentData());

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'xml',
        ]);
        $response->assertJson([
            'success' => true,
        ]);
        $this->assertStringContainsString('<?xml', $response->json('xml'));
        $this->assertStringContainsString('PaymentRequestMessage', $response->json('xml'));
    }

    public function test_payment_endpoint_works_with_acme_bank(): void
    {
        Bank::factory()->acme()->create();

        $response = $this->postJson('/api/v1/payments/acme', $this->getValidPaymentData());

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $this->assertStringContainsString('<?xml', $response->json('xml'));
    }

    public function test_payment_endpoint_returns_error_when_bank_not_found(): void
    {
        $response = $this->postJson('/api/v1/payments/nonexistent', $this->getValidPaymentData());

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
        ]);
        $this->assertArrayHasKey('message', $response->json());
    }

    public function test_payment_endpoint_accepts_optional_fields(): void
    {
        Bank::factory()->foodics()->create();

        $data = $this->getValidPaymentData();
        unset($data['notes'], $data['paymentType'], $data['chargeDetails']);

        $response = $this->postJson('/api/v1/payments/foodics', $data);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
    }
}
