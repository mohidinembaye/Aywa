<?php

namespace App\Providers\Modules;

use App\Audit\AuditSubscriber;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AuditServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les services d'audit.
     */
    public function register(): void
    {
        //
    }

    /**
     * Amorce les services d'audit et abonne l'AuditSubscriber aux événements applicatifs.
     */
    public function boot(): void
    {
        Event::subscribe(AuditSubscriber::class);
    }
}
