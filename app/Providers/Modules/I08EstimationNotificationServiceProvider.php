<?php

namespace App\Providers\Modules;

use App\Contracts\Services\QueueEstimationServiceInterface;
use App\Services\Estimation\QueueEstimationService;
use Illuminate\Support\ServiceProvider;

class I08EstimationNotificationServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les services du domaine Estimation & Notifications.
     */
    public function register(): void
    {
        $this->app->singleton(QueueEstimationServiceInterface::class, QueueEstimationService::class);
        $this->app->singleton(QueueEstimationService::class, QueueEstimationService::class);

        $this->app->singleton(
            \App\Contracts\Repositories\NotificationPreferenceRepositoryInterface::class,
            \App\Repositories\Eloquent\NotificationPreferenceRepository::class
        );

        $this->app->singleton(
            \App\Contracts\Services\NotificationGatewayInterface::class,
            \App\Services\Notifications\NotificationGatewayManager::class
        );

        $this->app->singleton(
            \App\Contracts\Services\TicketAlertServiceInterface::class,
            \App\Services\Notifications\TicketAlertService::class
        );
    }

    /**
     * Amorce les services, écouteurs et routes de l'Incrément 8.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\TicketCalled::class,
            \App\Listeners\Notifications\DispatchTicketCalledNotification::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \App\Events\TicketCalled::class,
            \App\Listeners\Notifications\TriggerQueueProgressiveAlerts::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \App\Events\TicketServed::class,
            \App\Listeners\Notifications\TriggerQueueProgressiveAlerts::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \App\Events\TicketAbsent::class,
            \App\Listeners\Notifications\TriggerQueueProgressiveAlerts::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \App\Events\TicketCancelled::class,
            \App\Listeners\Notifications\TriggerQueueProgressiveAlerts::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \App\Events\TicketCreated::class,
            \App\Listeners\Notifications\TriggerQueueProgressiveAlerts::class
        );
    }
}
