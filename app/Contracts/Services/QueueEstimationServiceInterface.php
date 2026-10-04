<?php

namespace App\Contracts\Services;

use App\Data\QueueWaitEstimateData;
use App\Models\Ticket;

interface QueueEstimationServiceInterface
{
    /**
     * Calcule l'estimation dynamique du temps d'attente pour un ticket existant.
     */
    public function estimateForTicket(Ticket $ticket): QueueWaitEstimateData;

    /**
     * Calcule l'estimation pour un nouvel arrivant potentiel dans la file.
     */
    public function estimateForNewcomer(string $queueId): QueueWaitEstimateData;
}
