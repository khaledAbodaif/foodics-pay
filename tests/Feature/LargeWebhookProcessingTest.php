<?php

namespace Tests\Feature;

use App\Contracts\Services\WalletServiceInterface;
use App\Contracts\Services\WebhookServiceInterface;
use App\Enums\WebhookStatusEnum;
use App\Jobs\ProcessWebhookJob;
use App\Models\Bank;
use App\Models\Transaction;
use App\Models\Webhook;
use App\Models\WebhookTransactionLog;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LargeWebhookProcessingTest extends TestCase
{
    private string $filePath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->filePath = base_path('tests/stub/generated_lines.txt');
    }

    public function test_large_webhook_can_be_processed_successfully(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $fileContent = File::get($this->filePath);

        $webhook = Webhook::factory()->foodics()->withPayload($fileContent)->create();

        $job = new ProcessWebhookJob($webhook->id);
        $job->handle(
            $this->app->make(WebhookServiceInterface::class),
            $this->app->make(WalletServiceInterface::class)
        );

        $webhook->refresh();
        $this->assertEquals(WebhookStatusEnum::Done, $webhook->status);
        $this->assertFalse($webhook->has_error);

        // Verify transactions were created
        $transactionCount = Transaction::where('webhook_id', $webhook->id)->count();

        // 999 because one line has duplicated reference
        $this->assertEquals(999, $transactionCount);
    }

    public function test_large_webhook_processing_performance(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $fileContent = File::get($this->filePath);

        $webhook = Webhook::factory()->foodics()->withPayload($fileContent)->create();

        $startTime = microtime(true);

        $job = new ProcessWebhookJob($webhook->id);
        $job->handle(
            $this->app->make(WebhookServiceInterface::class),
            $this->app->make(WalletServiceInterface::class)
        );

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $webhook->refresh();

        // Performance assertions
        // Should process 1000 transactions in under 5 seconds
        $this->assertLessThan(2.5, $executionTime, "Processing took {$executionTime} seconds, expected less than 2.5 seconds");

        // Verify webhook was completed successfully
        $this->assertEquals(WebhookStatusEnum::Done, $webhook->status);
        $this->assertFalse($webhook->has_error);
    }

    public function test_large_webhook_uses_bulk_insertion(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $fileContent = File::get($this->filePath);

        $webhook = Webhook::factory()->foodics()->withPayload($fileContent)->create();

        // Count database queries before processing
        \DB::enableQueryLog();
        \DB::flushQueryLog();

        $job = new ProcessWebhookJob($webhook->id);
        $job->handle(
            $this->app->make(WebhookServiceInterface::class),
            $this->app->make(WalletServiceInterface::class)
        );

        $queries = \DB::getQueryLog();
        $insertQueries = array_filter($queries, fn ($query) => stripos($query['query'], 'insert') !== false);

        $webhook->refresh();
        $transactionCount = Transaction::where('webhook_id', $webhook->id)->count();

        // Should use bulk insertion - number of insert queries should be much less than transaction count
        // Ideally 1 insert queries for all transactions or chunks count
        $this->assertEquals(1, count($insertQueries),
            'Used '.count($insertQueries)." insert queries for {$transactionCount} transactions. Should use bulk insertion."
        );

        \DB::disableQueryLog();
    }

    public function test_large_webhook_handles_mixed_valid_and_failed_transactions(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $fileContent = File::get($this->filePath);
        $fileContent .= '20250615156#202506159000999#note/debt payment march/internal_reference/A462JE81';
        $webhook = Webhook::factory()->foodics()->withPayload($fileContent)->create();

        $job = new ProcessWebhookJob($webhook->id);
        $job->handle(
            $this->app->make(WebhookServiceInterface::class),
            $this->app->make(WalletServiceInterface::class)
        );

        $webhook->refresh();

        // Should complete successfully even if some transactions fail
        $this->assertEquals(WebhookStatusEnum::Done, $webhook->status);

        // Should have both valid transactions and potentially failed transaction logs
        $transactionCount = Transaction::where('webhook_id', $webhook->id)->count();
        $failTransactionCount = WebhookTransactionLog::where('webhook_id', $webhook->id)->count();
        $this->assertEquals(999, $transactionCount);
        $this->assertTrue($webhook->has_error);
        $this->assertEquals(1, $failTransactionCount);
    }

    public function test_acme_bank_webhook_handles_mixed_valid_and_failed_transactions(): void
    {
        $bank = Bank::factory()->acme()->create();
        $fileContent = "156,50//202506159000001//20250615\n";
        $fileContent .= '156,50//202506159000001';
        $webhook = Webhook::factory()->acme()->withPayload($fileContent)->create();

        $job = new ProcessWebhookJob($webhook->id);
        $job->handle(
            $this->app->make(WebhookServiceInterface::class),
            $this->app->make(WalletServiceInterface::class)
        );

        $webhook->refresh();

        // Should complete successfully even if some transactions fail
        $this->assertEquals(WebhookStatusEnum::Done, $webhook->status);

        // Should have both valid transactions and potentially failed transaction logs
        $transactionCount = Transaction::where('webhook_id', $webhook->id)->count();
        $failTransactionCount = WebhookTransactionLog::where('webhook_id', $webhook->id)->count();
        $this->assertEquals(1, $transactionCount);
        $this->assertTrue($webhook->has_error);
        $this->assertEquals(1, $failTransactionCount);
    }
}
