<?php

namespace App\Providers;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Repositories\QueueRepository;
use App\Repositories\TicketRepository;
use App\Services\QueueService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(QueueRepositoryInterface::class, QueueRepository::class);
        $this->app->bind(TicketRepositoryInterface::class, TicketRepository::class);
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
