<?php

namespace App\Jobs;

use App\Contracts\Services\WalletServiceInterface;
use App\Contracts\Services\WebhookServiceInterface;
use App\Enums\WebhookStatusEnum;
use App\Models\Webhook;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * We use webhook ID instead of the full model to:
     * 1. Avoid serialization issues with large payloads
     * 2. Prevent stale data - always fetch fresh data when job runs
     * 3. Reduce queue payload size
     * 4. Handle model changes between dispatch and execution
     */
    public function __construct(
        public int $webhookId
    ) {}

    /**
     * Execute the job.
     */
    public function handle(WebhookServiceInterface $webhookService, WalletServiceInterface $walletService): void
    {

        try {
            $webhookDTO = $webhookService->findOrFail($this->webhookId);

            if ($webhookDTO->hasEmptyPayload()) {
                $webhookService->updateProcessWebhookStatus($webhookDTO->getId(), WebhookStatusEnum::Done);

                return;
            }

            $walletService->receiveMoney($webhookDTO);
        } catch (ModelNotFoundException $exception) {
            Log::warning("Error processing webhook {$this->webhookId} Not Found", [
                'exception' => $exception,
            ]);
        } catch (\Exception $e) {
            Log::warning("something went wrong {$this->webhookId}", [
                'exception' => $e,
            ]);
        }
    }
}
