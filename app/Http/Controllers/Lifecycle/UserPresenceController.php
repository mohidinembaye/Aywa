<?php

namespace App\Http\Controllers\Lifecycle;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\Lifecycle\TicketLifecycleService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserPresenceController extends Controller
{
    public function __construct(
        protected TicketLifecycleService $lifecycleService,
        protected QueueRepositoryInterface $queueRepository
    ) {}

    /**
     * Écran usager : « C'est votre tour ! » avec compte à rebours.
     * ZÉRO requête query dans le contrôleur : délégation exclusive aux Repositories.
     */
    public function yourTurn(Ticket $ticket): View|RedirectResponse
    {
        $status = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;

        // Redirection vers l'écran adapté si le statut a évolué
        if ($status === 'served') {
            return redirect()->route('tickets.presence.served', $ticket->tracking_code);
        }

        if (in_array($status, ['absent', 'expired'], true)) {
            return redirect()->route('tickets.presence.turn_passed', $ticket->tracking_code);
        }

        if ($status === 'cancelled') {
            return redirect()->route('tickets.presence.cancelled', $ticket->tracking_code);
        }

        // Récupération du délai de présence configuré via le Repository (0 query)
        $timeoutMinutes = $this->queueRepository->getPresenceTimeoutMinutes($ticket->queue_id, 5);

        // Calcul du temps restant en secondes
        $calledAt = $ticket->called_at ?? now();
        $expiresAt = (clone $calledAt)->addMinutes($timeoutMinutes);
        $secondsRemaining = max(0, Carbon::now('UTC')->diffInSeconds($expiresAt, false));

        return view('tickets.presence.your_turn', [
            'ticket' => $ticket,
            'timeoutMinutes' => $timeoutMinutes,
            'secondsRemaining' => (int) $secondsRemaining,
            'presenceConfirmed' => ! empty($ticket->presence_confirmed_at),
        ]);
    }

    /**
     * Action usager : « Je ne peux pas venir » (annulation volontaire).
     */
    public function cancel(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->lifecycleService->cancel($ticket, "Annulation volontaire par l'usager (« Je ne peux pas venir »)");

        return redirect()->route('tickets.presence.cancelled', $ticket->tracking_code);
    }

    /**
     * Écran usager : Confirmation de l'annulation.
     */
    public function cancelled(Ticket $ticket): View
    {
        return view('tickets.presence.cancelled', [
            'ticket' => $ticket,
        ]);
    }

    /**
     * Écran usager : « Votre tour est passé » (ticket absent ou expiré).
     */
    public function turnPassed(Ticket $ticket): View
    {
        return view('tickets.presence.turn_passed', [
            'ticket' => $ticket,
        ]);
    }

    /**
     * Écran usager : « Vous avez été servi ».
     */
    public function served(Ticket $ticket): View
    {
        return view('tickets.presence.served', [
            'ticket' => $ticket,
        ]);
    }
}
