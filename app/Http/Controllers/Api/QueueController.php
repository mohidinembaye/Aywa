<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\QueueResource;
use App\Services\QueueService;
use Illuminate\Http\JsonResponse;

/**
 * Contrôleur API pour la consultation des files et snapshots.
 */
class QueueController extends Controller
{
    /**
     * Consultation des métadonnées d'une file d'attente.
     */
    public function show(string $id, QueueService $queueService): JsonResponse
    {
        $queue = $queueService->findById($id);

        if (! $queue) {
            return response()->json([
                'status' => 'error',
                'message' => 'File d\'attente introuvable.',
            ], 404);
        }

        return (new QueueResource($queue))->response();
    }

    /**
     * Snapshot instantané d'une file d'attente (affluence, appel en cours, temps estimé).
     */
    public function snapshot(string $id, QueueService $queueService): JsonResponse
    {
        $snapshot = $queueService->getSnapshot($id);

        if (! $snapshot) {
            return response()->json([
                'status' => 'error',
                'message' => 'File d\'attente introuvable.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'queue_id' => $snapshot->queueId,
                'service_name' => $snapshot->serviceName,
                'organization_name' => $snapshot->organizationName,
                'waiting_count' => $snapshot->waitingCount,
                'currently_called_number' => $snapshot->currentlyCalledNumber,
                'currently_serving_number' => $snapshot->currentlyServingNumber,
                'next_tickets' => $snapshot->nextTickets,
                'estimated_wait_time_minutes' => $snapshot->estimatedWaitTimeMinutes,
            ],
        ]);
    }
}
