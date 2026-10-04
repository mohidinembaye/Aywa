<?php

namespace App\Console\Commands;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Jobs\GenerateDailyReportJob;
use App\Models\Queue;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DailyReportCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'aywa:daily-report 
                            {--date= : Date cible au format Y-m-d (défaut: aujourd\'hui)} 
                            {--async : Exécuter via le job en arrière-plan}';

    /**
     * The console command description.
     */
    protected $description = 'Génère et affiche le rapport consolidé d\'activité journalière des files d\'attente';

    public function handle(
        QueueRepositoryInterface $queueRepository,
        TicketRepositoryInterface $ticketRepository
    ): int {
        $date = $this->option('date') 
            ? Carbon::parse($this->option('date'))->toDateString() 
            : Carbon::today('UTC')->toDateString();

        if ($this->option('async')) {
            GenerateDailyReportJob::dispatch($date);
            $this->info("Job GenerateDailyReportJob distribué pour la date du {$date}.");
            return Command::SUCCESS;
        }

        $queues = $queueRepository->getOpenQueuesForDate($date);

        if ($queues->isEmpty()) {
            $queues = Queue::with(['service.establishment.organization', 'setting'])
                ->whereDate('date', $date)
                ->get();
        }

        $this->info("=== RAPPORT JOURNALIER AYWA DU {$date} ===");

        if ($queues->isEmpty()) {
            $this->comment("Aucune file d'attente enregistrée pour la date du {$date}.");
            return Command::SUCCESS;
        }

        $headers = [
            'Organisation',
            'Service',
            'Total',
            'En attente',
            'Servis',
            'Absents',
            'Annulés / Expirés',
            'Attente moy.',
            'Service moy.',
        ];

        $rows = [];
        $totalTickets = 0;
        $totalServed = 0;

        foreach ($queues as $queue) {
            $m = $ticketRepository->getDailyMetricsForQueue($queue->id, $date);
            $totalTickets += $m['total'];
            $totalServed += $m['served'];

            $rows[] = [
                $queue->service?->establishment?->organization?->name ?? 'N/A',
                $queue->service?->name ?? 'N/A',
                $m['total'],
                $m['waiting'],
                $m['served'],
                $m['absent'],
                ($m['cancelled'] + $m['expired']),
                $m['avg_wait_minutes'] . ' min',
                $m['avg_service_minutes'] . ' min',
            ];
        }

        $this->table($headers, $rows);

        $completionRate = $totalTickets > 0 ? round(($totalServed / $totalTickets) * 100, 1) : 0;
        $this->info("Synthèse : {$totalTickets} ticket(s) émis au total | {$totalServed} usager(s) servis ({$completionRate}% de complétion).");

        return Command::SUCCESS;
    }
}
