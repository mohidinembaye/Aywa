<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\QueueResource;
use App\Http\Resources\Api\TicketResource;
use App\Services\QueueService;
use App\Services\TicketService;
use DomainException;
use Illuminate\Http\JsonResponse;

/**
 * Contrôleur API pour le tableau de bord Agent.
 * Permet à un agent de visualiser sa file et d'orchestrer les appels.
 */
class AgentDashboardController extends Controller
{
    /**
     * Vue d'ensemble de la file pour le tableau de bord agent.
     */
    public function dashboard(string $queueId, QueueService $queueService): JsonResponse
    {
        $data = $queueService->getAgentDashboardData($queueId);

        if (! $data) {
            return response()->json([
                'status' => 'error',
                'message' => 'File d\'attente introuvable.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'queue' => (new QueueResource($data['queue']))->resolve(),
                'metrics' => $data['metrics'],
                'currently_called' => $data['currently_called'] ? (new TicketResource($data['currently_called']))->resolve() : null,
                'currently_serving' => $data['currently_serving'] ? (new TicketResource($data['currently_serving']))->resolve() : null,
                'waiting_tickets' => TicketResource::collection($data['waiting_tickets'])->resolve(),
            ],
        ]);
    }

    /**
     * Appel du prochain ticket en attente dans la file (FIFO).
     */
    public function callNext(string $queueId, TicketService $ticketService): JsonResponse
    {
        try {
            $ticket = $ticketService->callNext($queueId, auth()->id());
        } catch (DomainException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }

        if (! $ticket) {
            return response()->json([
                'status' => 'success',
                'message' => 'Aucun ticket en attente dans cette file.',
                'data' => null,
            ]);
        }

        return (new TicketResource($ticket))->response();
    }

    /**
     * Prise en charge d'un ticket au guichet.
     */
    public function serve(string $ticketId, TicketService $ticketService): JsonResponse
    {
        $ticket = $ticketService->findTicket($ticketId);

        if (! $ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        try {
            $updatedTicket = $ticketService->serve($ticket, auth()->id());
        } catch (DomainException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }

        return (new TicketResource($updatedTicket))->response();
    }

    /**
     * Clôture d'un ticket après service.
     */
    public function complete(string $ticketId, TicketService $ticketService): JsonResponse
    {
        $ticket = $ticketService->findTicket($ticketId);

        if (! $ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        try {
            $updatedTicket = $ticketService->complete($ticket, auth()->id());
        } catch (DomainException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }

        return (new TicketResource($updatedTicket))->response();
    }

    /**
     * Marquage d'un ticket comme absent.
     */
    public function markAbsent(string $ticketId, TicketService $ticketService): JsonResponse
    {
        $ticket = $ticketService->findTicket($ticketId);

        if (! $ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        try {
            $updatedTicket = $ticketService->markAbsent($ticket, auth()->id());
        } catch (DomainException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }

        return (new TicketResource($updatedTicket))->response();
    }
}
