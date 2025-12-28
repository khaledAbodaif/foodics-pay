<?php

namespace App\Providers;

use App\Contracts\Repositories\TransactionRepositoryInterface;
use App\Contracts\Repositories\WebhookRepositoryInterface;
use App\Contracts\Repositories\WebhookTransactionLogRepositoryInterface;
use App\Contracts\Services\WalletServiceInterface;
use App\Contracts\Services\WebhookServiceInterface;
use App\Repositories\TransactionRepository;
use App\Repositories\WebhookRepository;
use App\Repositories\WebhookTransactionLogRepository;
use App\Services\WalletService;
use App\Services\WebhookService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(WebhookRepositoryInterface::class, WebhookRepository::class);
        $this->app->bind(WebhookServiceInterface::class, WebhookService::class);
        $this->app->bind(TransactionRepositoryInterface::class, TransactionRepository::class);
        $this->app->bind(WebhookTransactionLogRepositoryInterface::class, WebhookTransactionLogRepository::class);
        $this->app->bind(WalletServiceInterface::class, WalletService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
