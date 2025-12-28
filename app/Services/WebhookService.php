<?php

namespace App\Services;

use App\Contracts\Repositories\WebhookRepositoryInterface;
use App\Contracts\Services\WebhookServiceInterface;
use App\DTOs\WebhookDTO;
use App\Enums\WebhookStatusEnum;
use App\Jobs\ProcessWebhookJob;
use App\Models\Webhook;

readonly class WebhookService implements WebhookServiceInterface
{
    public function __construct(
        private WebhookRepositoryInterface $repository
    ) {}

    public function storeWebhook(WebhookDTO $webhookDTO): void
    {
        $webhook = $this->repository->create($webhookDTO->toArray());

        // Dispatch job to process webhook asynchronously
        ProcessWebhookJob::dispatch($webhook->id);
    }

    public function findOrFail(int $id): WebhookDTO
    {
        $model = $this->repository->findOrFail($id);

        return WebhookDTO::from($model);
    }

    public function updateProcessWebhookStatus(int $webhookId, WebhookStatusEnum $status, bool $hasError = false): bool
    {
        $data = [
            'status' => $status,
            'has_error' => $hasError,
        ];

        if ($status->shouldSetProcessedAt()) {
            $data['processed_at'] = now();
        }

        if ($status->shouldSetFinalizedAt()) {
            $data['finalized_at'] = now();
        }

        return $this->repository->update($webhookId, $data);

    }
}
