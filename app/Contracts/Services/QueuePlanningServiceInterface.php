<?php

namespace App\Contracts\Services;

use App\Data\DailyQueueSummary;
use Carbon\CarbonInterface;

interface QueuePlanningServiceInterface
{
    /**
     * Ouvre les files du jour selon les plans de l'Agent.
     * Clôture d'abord les files de la veille (les tickets restants expirent).
     * Idempotent : rejouer cette méthode ne duplique aucune file et n'écrase rien.
     */
    public function openDailyQueues(CarbonInterface $date): DailyQueueSummary;
}
