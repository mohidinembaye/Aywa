<?php

namespace App\Providers\Modules;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Contracts\Services\NotificationGatewayInterface;
use App\Contracts\Services\QueueEstimationServiceInterface;
use App\Contracts\Services\TicketAlertServiceInterface;
use App\Events\TicketAbsent;
use App\Events\TicketCalled;
use App\Events\TicketCancelled;
use App\Events\TicketCreated;
use App\Events\TicketServed;
use App\Listeners\Notifications\DispatchTicketCalledNotification;
use App\Listeners\Notifications\TriggerQueueProgressiveAlerts;
use App\Repositories\Eloquent\NotificationPreferenceRepository;
use App\Services\Estimation\QueueEstimationService;
use App\Services\Notifications\NotificationGatewayManager;
use App\Services\Notifications\TicketAlertService;
use Illuminate\Support\Facades\Event;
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
            NotificationPreferenceRepositoryInterface::class,
            NotificationPreferenceRepository::class
        );

        $this->app->singleton(
            NotificationGatewayInterface::class,
            NotificationGatewayManager::class
        );

        $this->app->singleton(
            TicketAlertServiceInterface::class,
            TicketAlertService::class
        );
    }

    /**
     * Amorce les services, écouteurs et routes de l'Incrément 8.
     */
    public function boot(): void
    {
        Event::listen(
            TicketCalled::class,
            DispatchTicketCalledNotification::class
        );

        Event::listen(
            TicketCalled::class,
            TriggerQueueProgressiveAlerts::class
        );

        Event::listen(
            TicketServed::class,
            TriggerQueueProgressiveAlerts::class
        );

        Event::listen(
            TicketAbsent::class,
            TriggerQueueProgressiveAlerts::class
        );

        Event::listen(
            TicketCancelled::class,
            TriggerQueueProgressiveAlerts::class
        );

        Event::listen(
            TicketCreated::class,
            TriggerQueueProgressiveAlerts::class
        );
    }
}
