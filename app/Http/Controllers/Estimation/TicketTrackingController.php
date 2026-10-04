<?php

namespace App\Http\Controllers\Estimation;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\QueueEstimationServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Estimation\UpdateNotificationPreferencesRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketTrackingController extends Controller
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
        protected QueueEstimationServiceInterface $estimationService,
        protected NotificationPreferenceRepositoryInterface $preferenceRepository
    ) {}

    /**
     * Affiche l'écran de suivi en temps réel du ticket usager.
     */
    public function show(string $trackingCode): View
    {
        $ticket = $this->ticketRepository->findByTrackingCode($trackingCode);

        if (! $ticket) {
            abort(404, 'Ticket introuvable.');
        }

        $estimate = $this->estimationService->estimateForTicket($ticket);
        $preference = $this->preferenceRepository->findByTicketId($ticket->id);

        return view('tickets.tracking.show', compact('ticket', 'estimate', 'preference'));
    }

    /**
     * Met à jour les préférences de notification multicanale de l'usager.
     */
    public function updatePreferences(
        UpdateNotificationPreferencesRequest $request,
        string $trackingCode
    ): RedirectResponse {
        $ticket = $this->ticketRepository->findByTrackingCode($trackingCode);

        if (! $ticket) {
            abort(404, 'Ticket introuvable.');
        }

        $this->preferenceRepository->savePreference(
            $ticket->id,
            $request->input('channel'),
            $request->input('destination')
        );

        return redirect()
            ->route('tickets.tracking.show', $trackingCode)
            ->with('success', 'Vos préférences de notification ont été enregistrées avec succès.');
    }
}
