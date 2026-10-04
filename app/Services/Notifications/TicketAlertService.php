<?php

namespace App\Services\Notifications;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\QueueEstimationServiceInterface;
use App\Contracts\Services\TicketAlertServiceInterface;
use App\Enums\NotificationChannel;
use App\Jobs\SendTicketNotificationJob;
use App\Models\Ticket;

class TicketAlertService implements TicketAlertServiceInterface
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
        protected QueueEstimationServiceInterface $estimationService,
        protected NotificationPreferenceRepositoryInterface $preferenceRepository
    ) {}

    public function checkAndDispatchProgressiveAlerts(string $queueId): int
    {
        $waitingTickets = $this->ticketRepository->getWaitingTicketsForQueue($queueId);
        $dispatchedCount = 0;

        foreach ($waitingTickets as $ticket) {
            $pref = $this->preferenceRepository->findByTicketId($ticket->id);

            if (! $pref || $pref->channel === NotificationChannel::NONE) {
                continue;
            }

            $estimate = $this->estimationService->estimateForTicket($ticket);
            $position = $estimate->position;

            // Seuil 1: Prochain dans la file (Imminent)
            if ($position <= 1 && ! $pref->notified_imminent) {
                $this->preferenceRepository->markNotified($ticket->id, 'imminent');
                $this->preferenceRepository->markNotified($ticket->id, 'preparing');
                $this->preferenceRepository->markNotified($ticket->id, 'approaching');

                SendTicketNotificationJob::dispatch($ticket->id, 'imminent', [
                    'position' => $position,
                    'estimated_wait_minutes' => $estimate->estimatedWaitMinutes,
                ]);

                $dispatchedCount++;
            }
            // Seuil 2: Moins de 5 personnes (Préparation)
            elseif ($position <= 5 && ! $pref->notified_preparing) {
                $this->preferenceRepository->markNotified($ticket->id, 'preparing');
                $this->preferenceRepository->markNotified($ticket->id, 'approaching');

                SendTicketNotificationJob::dispatch($ticket->id, 'preparing', [
                    'position' => $position,
                    'estimated_wait_minutes' => $estimate->estimatedWaitMinutes,
                ]);

                $dispatchedCount++;
            }
            // Seuil 3: Moins de 20 personnes (Approche)
            elseif ($position <= 20 && ! $pref->notified_approaching) {
                $this->preferenceRepository->markNotified($ticket->id, 'approaching');

                SendTicketNotificationJob::dispatch($ticket->id, 'approaching', [
                    'position' => $position,
                    'estimated_wait_minutes' => $estimate->estimatedWaitMinutes,
                ]);

                $dispatchedCount++;
            }
        }

        return $dispatchedCount;
    }

    public function dispatchCalledAlert(Ticket $ticket, ?string $counterName = null): void
    {
        $pref = $this->preferenceRepository->findByTicketId($ticket->id);

        if (! $pref || $pref->channel === NotificationChannel::NONE || $pref->notified_called) {
            return;
        }

        $this->preferenceRepository->markNotified($ticket->id, 'called');

        SendTicketNotificationJob::dispatch($ticket->id, 'called', [
            'counter_name' => $counterName ?? 'Guichet',
        ]);
    }
}
