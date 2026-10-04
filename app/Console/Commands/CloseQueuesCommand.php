<?php

namespace App\Console\Commands;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Models\Queue;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CloseQueuesCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'aywa:close-queues 
                            {--date= : Date cible au format Y-m-d (défaut: aujourd\'hui)}';

    /**
     * The console command description.
     */
    protected $description = 'Clôture les files d\'attente ouvertes et expire les tickets résiduels en attente';

    public function handle(
        QueueRepositoryInterface $queueRepository,
        TicketRepositoryInterface $ticketRepository
    ): int {
        $date = $this->option('date') 
            ? Carbon::parse($this->option('date'))->toDateString() 
            : Carbon::today('UTC')->toDateString();

        $this->info("=== AYWA : Clôture des files d'attente pour le {$date} ===");

        $openQueues = $queueRepository->getOpenQueuesForDate($date);

        if ($openQueues->isEmpty()) {
            $this->comment("Aucune file ouverte trouvée pour le {$date}.");
            return Command::SUCCESS;
        }

        $totalExpiredTickets = 0;
        foreach ($openQueues as $queue) {
            $expired = $ticketRepository->expireWaitingTicketsForQueue($queue->id);
            $totalExpiredTickets += $expired;
        }

        $closedQueuesCount = $queueRepository->closeAllActiveQueuesForDate($date);

        $this->info("Clôture effectuée : {$closedQueuesCount} file(s) fermée(s), {$totalExpiredTickets} ticket(s) en attente expiré(s).");

        return Command::SUCCESS;
    }
}
