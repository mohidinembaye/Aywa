<?php

namespace App\Providers;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Repositories\EloquentTicketRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les liaisons (bindings) des interfaces de repositories.
     * Respecte le principe d'inversion des dépendances (DIP).
     */
    public function register(): void
    {
        $this->app->bind(TicketRepositoryInterface::class, EloquentTicketRepository::class);
    }

    /**
     * Amorce les services de l'application.
     */
    public function boot(): void
    {
        //
    }
}
