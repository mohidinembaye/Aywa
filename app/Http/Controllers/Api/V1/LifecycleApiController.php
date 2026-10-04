<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lifecycle\CheckInTicketRequest;
use App\Models\Ticket;
use App\Services\Lifecycle\CheckIn\TicketCheckInService;
use App\Services\Lifecycle\TicketLifecycleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LifecycleApiController extends Controller
{
    public function __construct(
        protected TicketLifecycleService $lifecycleService,
        protected TicketCheckInService $checkInService
    ) {}

    /**
     * API : Appeler le prochain ticket de la file.
     * ZÉRO requête query dans le contrôleur.
     */
    public function callNext(string $queueId): JsonResponse
    {
        $agentId = auth()->id();
        if (empty($agentId)) {
            return response()->json(['message' => 'Non authentifié. Action réservée aux agents.'], 401);
        }

        $ticket = $this->lifecycleService->callNext($queueId, $agentId);

        if (! $ticket) {
            return response()->json([
                'status' => 'empty',
                'message' => "Aucun ticket en attente dans la file.",
            ], 200);
        }

        $status = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;

        return response()->json([
            'status' => 'success',
            'ticket' => [
                'id' => $ticket->id,
                'number' => $ticket->number,
                'tracking_code' => $ticket->tracking_code,
                'status' => $status,
                'called_at' => $ticket->called_at?->toIso8601String(),
            ],
        ], 200);
    }

    /**
     * API : Démarrer la prise en charge d'un ticket.
     */
    public function startServing(Ticket $ticket): JsonResponse
    {
        $agentId = auth()->id();
        if (empty($agentId)) {
            return response()->json(['message' => 'Non authentifié. Action réservée aux agents.'], 401);
        }

        $this->lifecycleService->startServing($ticket, $agentId);

        $status = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;

        return response()->json([
            'status' => 'success',
            'ticket' => [
                'id' => $ticket->id,
                'number' => $ticket->number,
                'status' => $status,
                'serving_at' => $ticket->serving_at?->toIso8601String(),
            ],
        ], 200);
    }

    /**
     * API : Terminer le service au guichet.
     */
    public function completeServing(Ticket $ticket): JsonResponse
    {
        $agentId = auth()->id();
        if (empty($agentId)) {
            return response()->json(['message' => 'Non authentifié. Action réservée aux agents.'], 401);
        }

        $this->lifecycleService->completeServing($ticket, $agentId);

        $status = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;

        return response()->json([
            'status' => 'success',
            'ticket' => [
                'id' => $ticket->id,
                'number' => $ticket->number,
                'status' => $status,
                'served_at' => $ticket->served_at?->toIso8601String(),
            ],
        ], 200);
    }

    /**
     * API : Marquer l'usager absent.
     */
    public function markAbsent(Ticket $ticket): JsonResponse
    {
        $agentId = auth()->id();
        if (empty($agentId)) {
            return response()->json(['message' => 'Non authentifié. Action réservée aux agents.'], 401);
        }

        $this->lifecycleService->markAbsent($ticket, $agentId);

        $status = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;

        return response()->json([
            'status' => 'success',
            'ticket' => [
                'id' => $ticket->id,
                'number' => $ticket->number,
                'status' => $status,
            ],
        ], 200);
    }

    /**
     * API : Annulation volontaire d'un ticket.
     */
    public function cancel(Request $request, Ticket $ticket): JsonResponse
    {
        $reason = $request->input('reason', "Annulation volontaire par l'usager");
        $this->lifecycleService->cancel($ticket, $reason);

        $status = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;

        return response()->json([
            'status' => 'success',
            'ticket' => [
                'id' => $ticket->id,
                'number' => $ticket->number,
                'status' => $status,
            ],
        ], 200);
    }

    /**
     * API : Enregistrer l'arrivée physique via scan QR code ou code de suivi.
     */
    public function checkIn(CheckInTicketRequest $request): JsonResponse
    {
        $operator = auth()->user();

        $result = $this->checkInService->checkIn($request->validated('token'), $operator);

        $statusCode = $result->success ? 200 : 422;

        $ticketStatus = null;
        if ($result->ticket) {
            $ticketStatus = $result->ticket->status instanceof \BackedEnum
                ? $result->ticket->status->value
                : (string) $result->ticket->status;
        }

        return response()->json([
            'success' => $result->success,
            'message' => $result->message,
            'already_checked_in' => $result->alreadyCheckedIn,
            'ticket' => $result->ticket ? [
                'id' => $result->ticket->id,
                'number' => $result->ticket->number,
                'status' => $ticketStatus,
                'checked_in_at' => $result->ticket->checked_in_at?->toIso8601String(),
                'presence_confirmed_at' => $result->ticket->presence_confirmed_at?->toIso8601String(),
            ] : null,
        ], $statusCode);
    }
}
