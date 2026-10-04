<?php

namespace App\Http\Controllers\Api\V1;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\QueueEstimationServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Estimation\UpdateNotificationPreferencesRequest;
use Illuminate\Http\JsonResponse;

class TicketEstimationApiController extends Controller
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
        protected QueueEstimationServiceInterface $estimationService,
        protected NotificationPreferenceRepositoryInterface $preferenceRepository
    ) {}

    /**
     * Récupère l'estimation en temps réel pour un ticket donné via son tracking_code.
     */
    public function estimate(string $trackingCode): JsonResponse
    {
        $ticket = $this->ticketRepository->findByTrackingCode($trackingCode);

        if (! $ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        $estimate = $this->estimationService->estimateForTicket($ticket);

        return response()->json([
            'success' => true,
            'ticket' => [
                'number' => $ticket->number,
                'tracking_code' => $ticket->tracking_code,
                'status' => $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status,
            ],
            'estimate' => $estimate->toArray(),
        ]);
    }

    /**
     * Met à jour les préférences de notification du ticket par API.
     */
    public function updatePreferences(
        UpdateNotificationPreferencesRequest $request,
        string $trackingCode
    ): JsonResponse {
        $ticket = $this->ticketRepository->findByTrackingCode($trackingCode);

        if (! $ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        $pref = $this->preferenceRepository->savePreference(
            $ticket->id,
            $request->input('channel'),
            $request->input('destination')
        );

        return response()->json([
            'success' => true,
            'message' => 'Préférences de notification enregistrées avec succès.',
            'preference' => [
                'channel' => $pref->channel instanceof \BackedEnum ? $pref->channel->value : (string) $pref->channel,
                'destination' => $pref->destination,
                'notified_approaching' => (bool) $pref->notified_approaching,
                'notified_preparing' => (bool) $pref->notified_preparing,
                'notified_imminent' => (bool) $pref->notified_imminent,
                'notified_called' => (bool) $pref->notified_called,
            ],
        ]);
    }
}
