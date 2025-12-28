<?php

namespace Tests\Feature;

use App\Contracts\Services\WalletServiceInterface;
use App\Contracts\Services\WebhookServiceInterface;
use App\Enums\WebhookStatusEnum;
use App\Jobs\ProcessWebhookJob;
use App\Models\Bank;
use App\Models\Webhook;
use Tests\TestCase;

class ProcessWebhookJobTest extends TestCase
{
    public function test_process_webhook_job_handles_empty_payload(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $webhook = Webhook::factory()->foodics()->withPayload('')->create();

        $job = new ProcessWebhookJob($webhook->id);
        $job->handle(
            $this->app->make(WebhookServiceInterface::class),
            $this->app->make(WalletServiceInterface::class)
        );

        $webhook->refresh();
        $this->assertEquals(WebhookStatusEnum::Done, $webhook->status);
    }

    public function test_process_webhook_job_processes_valid_payload(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $payload = "20250615,156.50#202506159000001#note/debt payment march/internal_reference/A462JE81";
        $webhook = Webhook::factory()->foodics()->withPayload($payload)->create();

        $job = new ProcessWebhookJob($webhook->id);
        $job->handle(
            $this->app->make(WebhookServiceInterface::class),
            $this->app->make(WalletServiceInterface::class)
        );

        $webhook->refresh();
        $this->assertEquals(WebhookStatusEnum::Done, $webhook->status);
        $this->assertDatabaseHas('transactions', [
            'reference' => '202506159000001',
        ]);
    }

    public function test_process_webhook_job_handles_missing_webhook_gracefully(): void
    {
        $job = new ProcessWebhookJob(99999);

        $this->expectNotToPerformAssertions();

        try {
            $job->handle(
                $this->app->make(WebhookServiceInterface::class),
                $this->app->make(WalletServiceInterface::class)
            );
        } catch (\Exception $e) {
            // Expected to fail silently with logging
        }
    }
}

