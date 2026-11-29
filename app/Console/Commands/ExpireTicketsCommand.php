<?php

namespace App\Console\Commands;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Jobs\ExpireCalledTicketsJob;
use App\Services\Lifecycle\TicketLifecycleService;
use Illuminate\Console\Command;

class ExpireTicketsCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'aywa:expire-tickets 
                            {--grace= : Délai de grâce spécifique en secondes (défaut: 300s)} 
                            {--async : Exécuter via le job en arrière-plan}';

    /**
     * The console command description.
     */
    protected $description = 'Détecte les tickets appelés non honorés dans le délai de grâce et les expire';

    public function handle(
        TicketRepositoryInterface $ticketRepository,
        TicketLifecycleService $lifecycleService
    ): int {
        $grace = $this->option('grace') ? (int) $this->option('grace') : 300;

        if ($this->option('async')) {
            ExpireCalledTicketsJob::dispatch($grace);
            $this->info("Job ExpireCalledTicketsJob distribué avec délai de grâce = {$grace}s.");

            return Command::SUCCESS;
        }

        $tickets = $ticketRepository->getCalledTicketsExceedingGracePeriod($grace);

        if ($tickets->isEmpty()) {
            $this->comment("Aucun ticket appelé n'a dépassé son délai de grâce.");

            return Command::SUCCESS;
        }

        $count = 0;
        foreach ($tickets as $ticket) {
            $lifecycleService->expireTicket($ticket, 'Délai de présence dépassé');
            $this->line("  [EXPIRED] Ticket {$ticket->number} (Code: {$ticket->tracking_code}) expiré.");
            $count++;
        }

        $this->info("Traitement terminé : {$count} ticket(s) passé(s) à l'état 'expired'.");

        return Command::SUCCESS;
    }
}
