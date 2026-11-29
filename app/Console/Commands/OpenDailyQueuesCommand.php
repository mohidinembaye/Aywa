<?php

namespace App\Console\Commands;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Jobs\OpenDailyQueuesJob;
use Carbon\Carbon;
use Illuminate\Console\Command;

class OpenDailyQueuesCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'aywa:open-daily-queues 
                            {--date= : Date cible au format Y-m-d (défaut: aujourd\'hui)} 
                            {--async : Exécuter de manière asynchrone via la file de jobs}';

    /**
     * The console command description.
     */
    protected $description = 'Clôture les files antérieures et ouvre les files du jour pour chaque service actif';

    public function handle(QueueRepositoryInterface $queueRepository): int
    {
        $date = $this->option('date')
            ? Carbon::parse($this->option('date'))->toDateString()
            : Carbon::today('UTC')->toDateString();

        $this->info("=== AYWA : Ouverture automatique des files d'attente pour le {$date} ===");

        if ($this->option('async')) {
            OpenDailyQueuesJob::dispatch($date);
            $this->info("Job OpenDailyQueuesJob distribué dans la file d'attente pour le {$date}.");

            return Command::SUCCESS;
        }

        // 1. Clôture des files antérieures non fermées
        $closed = $queueRepository->closeQueuesOlderThan($date);
        if ($closed > 0) {
            $this->comment("  ↳ {$closed} file(s) antérieure(s) ont été clôturées.");
        }

        // 2. Récupération et traitement des services actifs
        $services = $queueRepository->getAllActiveServices();
        $dayOfWeek = Carbon::parse($date)->dayOfWeek;
        $opened = 0;
        $skipped = 0;

        foreach ($services as $service) {
            $plans = $service->queuePlans;

            if ($plans->isNotEmpty()) {
                $todayPlan = $plans->first(fn ($p) => (int) $p->day_of_week === $dayOfWeek && $p->is_active);
                if (! $todayPlan) {
                    $skipped++;

                    continue;
                }
            }

            $queue = $queueRepository->openDailyQueueForService($service->id, $date);
            $this->line("  [OK] Service '{$service->name}' -> File ouverte (ID: {$queue->id})");
            $opened++;
        }

        $this->info("Opération terminée avec succès : {$opened} file(s) ouverte(s), {$skipped} ignorée(s) selon planning.");

        return Command::SUCCESS;
    }
}
