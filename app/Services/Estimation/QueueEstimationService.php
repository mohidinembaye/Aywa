<?php

namespace App\Services\Estimation;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\QueueEstimationServiceInterface;
use App\Data\QueueWaitEstimateData;
use App\Models\Ticket;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Service d'estimation dynamique du temps d'attente pour les tickets et files d'attente.
 *
 * RÈGLE D'OR : ZÉRO requête query dans le service.
 * Toutes les lectures et comptages sont délégués exclusivement à TicketRepositoryInterface
 * et QueueRepositoryInterface.
 */
class QueueEstimationService implements QueueEstimationServiceInterface
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
        protected QueueRepositoryInterface $queueRepository
    ) {}

    /**
     * Calcule l'estimation dynamique pour un ticket existant.
     */
    public function estimateForTicket(Ticket $ticket): QueueWaitEstimateData
    {
        $status = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;

        // Si le ticket n'est plus en attente, le temps d'attente résiduel est nul
        if ($status !== 'waiting') {
            $now = Carbon::now('UTC');
            $callTime = $ticket->called_at ?? $now;

            return new QueueWaitEstimateData(
                position: 0,
                waitingBefore: 0,
                estimatedWaitMinutes: 0,
                estimatedCallTime: $callTime,
                averageServiceDurationMinutes: $this->resolveAverageDuration($ticket->queue_id)['duration'],
                activeCountersCount: $this->resolveActiveCounters($ticket->queue_id),
                confidenceLevel: 'high',
                ticketStatus: $status
            );
        }

        // 1. Calcul de la position (FIFO via Repository, 0 query)
        $waitingBefore = $this->ticketRepository->countWaitingBefore(
            $ticket->queue_id,
            $ticket->joined_at ?? Carbon::now('UTC'),
            (string) $ticket->id
        );
        $position = $waitingBefore + 1;

        // 2. Calcul de la durée moyenne de service (moyenne glissante réelle ou durée par défaut)
        $durationData = $this->resolveAverageDuration($ticket->queue_id);
        $averageDuration = $durationData['duration'];
        $confidenceLevel = $durationData['confidence'];

        // 3. Détection des guichets actifs (agents servant activement sur la file)
        $activeCounters = $this->resolveActiveCounters($ticket->queue_id);

        // 4. Formule d'estimation : ceil((waitingBefore * averageDuration) / activeCounters)
        $estimatedWaitMinutes = (int) ceil(($waitingBefore * $averageDuration) / $activeCounters);
        $estimatedCallTime = Carbon::now('UTC')->addMinutes($estimatedWaitMinutes);

        return new QueueWaitEstimateData(
            position: $position,
            waitingBefore: $waitingBefore,
            estimatedWaitMinutes: $estimatedWaitMinutes,
            estimatedCallTime: $estimatedCallTime,
            averageServiceDurationMinutes: $averageDuration,
            activeCountersCount: $activeCounters,
            confidenceLevel: $confidenceLevel,
            ticketStatus: 'waiting'
        );
    }

    /**
     * Calcule l'estimation pour un nouvel arrivant potentiel dans la file.
     */
    public function estimateForNewcomer(string $queueId): QueueWaitEstimateData
    {
        $counts = $this->ticketRepository->getCountsByStatusForQueue($queueId);
        $waitingBefore = (int) ($counts['waiting'] ?? 0);
        $position = $waitingBefore + 1;

        $durationData = $this->resolveAverageDuration($queueId);
        $averageDuration = $durationData['duration'];
        $confidenceLevel = $durationData['confidence'];

        $activeCounters = $this->resolveActiveCounters($queueId);

        $estimatedWaitMinutes = (int) ceil(($waitingBefore * $averageDuration) / $activeCounters);
        $estimatedCallTime = Carbon::now('UTC')->addMinutes($estimatedWaitMinutes);

        return new QueueWaitEstimateData(
            position: $position,
            waitingBefore: $waitingBefore,
            estimatedWaitMinutes: $estimatedWaitMinutes,
            estimatedCallTime: $estimatedCallTime,
            averageServiceDurationMinutes: $averageDuration,
            activeCountersCount: $activeCounters,
            confidenceLevel: $confidenceLevel,
            ticketStatus: 'waiting'
        );
    }

    /**
     * Résout la durée moyenne de service à partir des tickets récemment servis ou de la configuration par défaut.
     * ZÉRO requête query : délégation au Repository.
     *
     * @return array{duration: int, confidence: string}
     */
    protected function resolveAverageDuration(string $queueId): array
    {
        $recentlyServed = $this->ticketRepository->getRecentlyServedTickets($queueId, 10);

        if ($recentlyServed->isNotEmpty()) {
            $totalMinutes = 0;
            $count = 0;

            foreach ($recentlyServed as $ticket) {
                if ($ticket->serving_at && $ticket->served_at) {
                    $start = Carbon::parse($ticket->serving_at);
                    $end = Carbon::parse($ticket->served_at);
                    $diffSeconds = abs($end->diffInSeconds($start));
                    $diffMinutes = max(1, (int) round($diffSeconds / 60));

                    $totalMinutes += $diffMinutes;
                    $count++;
                }
            }

            if ($count > 0) {
                $avg = (int) max(1, round($totalMinutes / $count));
                $confidence = $count >= 5 ? 'high' : 'medium';

                return [
                    'duration' => $avg,
                    'confidence' => $confidence,
                ];
            }
        }

        // Repli (Fallback) sur la durée configurée pour le service
        $defaultDuration = $this->queueRepository->getServiceDefaultDurationMinutes($queueId, 15);

        return [
            'duration' => max(1, $defaultDuration),
            'confidence' => 'default',
        ];
    }

    /**
     * Détecte le nombre de guichets actifs sur la file.
     * ZÉRO requête query : délégation au Repository.
     */
    protected function resolveActiveCounters(string $queueId): int
    {
        $servingTickets = $this->ticketRepository->getServingTicketsForQueue($queueId);
        $servingCount = $servingTickets->count();

        return max(1, $servingCount);
    }
}
