<?php

namespace App\Services;

use App\Contracts\Repositories\TransactionRepositoryInterface;
use App\Contracts\Repositories\WebhookTransactionLogRepositoryInterface;
use App\Contracts\Services\WalletServiceInterface;
use App\Contracts\Services\WebhookServiceInterface;
use App\DTOs\WebhookDTO;
use App\Enums\WebhookStatusEnum;
use App\Services\Traits\WebhookHandler;

class WalletService implements WalletServiceInterface
{
    use WebhookHandler;

    public function __construct(
        public readonly WebhookServiceInterface $webhookService,
        private readonly WebhookTransactionLogRepositoryInterface $webhookTransactionLogRepository,
        private readonly TransactionRepositoryInterface $transactionRepository

    ) {}

    /**
     * Process incoming webhook and handle transactions.
     *
     * @throws \Exception
     */
    public function receiveMoney(WebhookDTO $webhookDTO): void
    {

        $bankService = $this->getBankInstance($webhookDTO);

        $transactionsList = $bankService->parsWebhook($webhookDTO);

        $this->handleValidTransaction($transactionsList);

        $this->handleFailTransaction($transactionsList);

        $this->webhookService->updateProcessWebhookStatus($webhookDTO->id, WebhookStatusEnum::Done, $transactionsList->hasFailTransaction());

    }
}
