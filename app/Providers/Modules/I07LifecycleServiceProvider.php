<?php

namespace App\Providers\Modules;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\TicketStateMachineInterface;
use App\Listeners\TicketEventSubscriber;
use App\Models\Ticket;
use App\Observers\TicketObserver;
use App\Repositories\Eloquent\QueueRepository;
use App\Repositories\Eloquent\TicketRepository;
use App\Services\Lifecycle\TicketStateMachine;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class I07LifecycleServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les services du domaine Lifecycle.
     */
    public function register(): void
    {
        $this->app->singleton(TicketStateMachineInterface::class, TicketStateMachine::class);
        $this->app->singleton(TicketStateMachine::class, TicketStateMachine::class);

        if (! $this->app->bound(TicketRepositoryInterface::class)) {
            $this->app->bind(TicketRepositoryInterface::class, TicketRepository::class);
        }

        if (! $this->app->bound(QueueRepositoryInterface::class)) {
            $this->app->bind(QueueRepositoryInterface::class, QueueRepository::class);
        }
    }

    /**
     * Amorce les observers, les subscribers et les menus de l'Incrément 7.
     */
    public function boot(): void
    {
        // 1. Enregistrement de l'Observer Eloquent
        Ticket::observe(TicketObserver::class);

        // 2. Enregistrement du Subscriber d'événements
        Event::subscribe(TicketEventSubscriber::class);
    }
}
