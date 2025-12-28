<?php

namespace Tests\Feature;

use App\Models\Bank;
use Tests\TestCase;

class WebhookControllerTest extends TestCase
{
    public function test_webhook_endpoint_stores_webhook_successfully(): void
    {
        Bank::factory()->foodics()->create();

        $payload = "20250615,156.50#202506159000001#note/debt payment march/internal_reference/A462JE81";

        $response = $this->call('POST', '/api/v1/webhooks/foodics', [], [], [], [
            'CONTENT_TYPE' => 'text/plain',
        ], $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('webhooks', [
            'bank' => 'foodics',
        ]);
    }

    public function test_webhook_endpoint_stores_payload_correctly(): void
    {
        Bank::factory()->foodics()->create();

        $payload = "20250615,156.50#202506159000001#note/debt payment march/internal_reference/A462JE81";

        $this->call('POST', '/api/v1/webhooks/foodics', [], [], [], [
            'CONTENT_TYPE' => 'text/plain',
        ], $payload);

        $this->assertDatabaseHas('webhooks', [
            'bank' => 'foodics',
            'payload' => $payload,
        ]);
    }

    public function test_webhook_endpoint_works_with_different_banks(): void
    {
        Bank::factory()->foodics()->create();
        Bank::factory()->acme()->create();

        $payload = "test payload";

        $response = $this->call('POST', '/api/v1/webhooks/acme', [], [], [], [
            'CONTENT_TYPE' => 'text/plain',
        ], $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('webhooks', [
            'bank' => 'acme',
        ]);
    }

    public function test_webhook_endpoint_handles_empty_payload(): void
    {
        Bank::factory()->foodics()->create();

        $response = $this->call('POST', '/api/v1/webhooks/foodics', [], [], [], [
            'CONTENT_TYPE' => 'text/plain',
        ], '');

        $response->assertStatus(200);
        $this->assertDatabaseHas('webhooks', [
            'bank' => 'foodics',
            'payload' => '',
        ]);
    }
}

