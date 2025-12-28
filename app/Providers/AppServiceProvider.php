<?php

namespace App\Providers;

use App\Contracts\Repositories\WebhookRepositoryInterface;
use App\Contracts\Services\WebhookServiceInterface;
use App\Repositories\WebhookRepository;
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
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
