<?php

namespace App\Providers;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\QrCodeServiceInterface;
use App\Contracts\Services\StorageServiceInterface;
use App\Contracts\Services\TicketCheckInServiceInterface;
use App\Repositories\EloquentQueueRepository;
use App\Repositories\EloquentTicketRepository;
use App\Repositories\QueueRepository;
use App\Repositories\TicketRepository;
use App\Services\AywaQueueManager;
use App\Services\QrCodeService;
use App\Services\QueueService;
use App\Services\StorageService;
use App\Services\TicketCheckInService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(QueueRepositoryInterface::class, QueueRepository::class);
        $this->app->bind(TicketRepositoryInterface::class, EloquentTicketRepository::class);
        $this->app->bind(StorageServiceInterface::class, StorageService::class);
        $this->app->bind(QrCodeServiceInterface::class, QrCodeService::class);
        $this->app->bind(TicketCheckInServiceInterface::class, TicketCheckInService::class);

        $this->app->singleton(AywaQueueManager::class);
        $this->app->alias(AywaQueueManager::class, 'aywa.queue');

        $this->app->singleton(QueueService::class, function ($app) {
            return new QueueService(
                $app->make(QueueRepositoryInterface::class),
                $app->make(TicketRepositoryInterface::class),
                new \App\Queue\Queries\NextTicketQuery($app->make(TicketRepositoryInterface::class)),
                new \App\Queue\Queries\QueuePositionQuery($app->make(TicketRepositoryInterface::class)),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
