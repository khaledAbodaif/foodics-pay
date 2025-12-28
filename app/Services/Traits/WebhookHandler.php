<?php

namespace App\Services\Traits;

use App\Contracts\Services\BankServiceInterface;
use App\DTOs\TransactionsListDTO;
use App\DTOs\WebhookDTO;
use App\Enums\WebhookStatusEnum;

trait WebhookHandler
{
    /**
     * Get bank service instance from webhook.
     *
     * @throws \Exception
     */
    public function getBankInstance(WebhookDTO $webhookDTO): BankServiceInterface
    {
        if (! $webhookDTO->hasBankRelation()) {
            $this->webhookService->updateProcessWebhookStatus($webhookDTO->getId(), WebhookStatusEnum::Failed, true);
            $this->webhookTransactionLogRepository->create($webhookDTO, 'Bank not found');

            throw new \Exception('Bank not found');
        }

        return $webhookDTO->getBankRelation()->getInstance();
    }

    public function handleFailTransaction(TransactionsListDTO $transactionsList): void
    {
        if ($transactionsList->hasFailTransaction()) {

            $this->webhookTransactionLogRepository->storeBulk($transactionsList->getFailTransactionAsArray());
        }

    }

    public function handleValidTransaction(TransactionsListDTO $transactionsList): void
    {
        if ($transactionsList->hasValidTransaction()) {

            $this->transactionRepository->storeBulk($transactionsList->getValidTransactionAsArray());
        }

    }
}
