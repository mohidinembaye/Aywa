<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Planificateur de Tâches Périodiques (Laravel Scheduler)
|--------------------------------------------------------------------------
|
| Automatisation des cycles de vie des files et tickets :
| 1. Ouverture des files du jour à 00h00
| 2. Expiration des tickets appelés sans présence chaque minute
| 3. Rapport d'activité consolidé à 23h30
| 4. Clôture des files d'attente à 23h59
|
*/

// 1. Ouverture automatique des files d'attente du jour (00:00)
Schedule::command('aywa:open-daily-queues')
    ->dailyAt('00:00')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/scheduler-queues.log'));

// 2. Vérification et expiration des tickets appelés chaque minute
Schedule::command('aywa:expire-tickets')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();

// 3. Rapport journalier consolidé en fin de journée (23:30)
Schedule::command('aywa:daily-report')
    ->dailyAt('23:30')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/scheduler-reports.log'));

// 4. Clôture définitive des files d'attente à minuit (23:59)
Schedule::command('aywa:close-queues')
    ->dailyAt('23:59')
    ->withoutOverlapping();

