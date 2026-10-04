<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Services\QueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function __construct(
        protected QueueService $queueService,
    ) {}

    public function agent(Queue $queue): View
    {
        $this->authorize('view', $queue);

        $snapshot = $this->queueService->snapshot($queue->id);

        return view('agent.queue.index', [
            'queue' => $queue,
            'snapshot' => $snapshot,
            'nextTickets' => $snapshot->nextTickets,
            'waitingCount' => $snapshot->waitingCount,
        ]);
    }

    public function host(Queue $queue): View
    {
        $this->authorize('view', $queue);

        $snapshot = $this->queueService->snapshot($queue->id);

        return view('host.queue.index', [
            'queue' => $queue,
            'snapshot' => $snapshot,
            'nextTickets' => $snapshot->nextTickets,
            'waitingCount' => $snapshot->waitingCount,
        ]);
    }

    public function callNext(Queue $queue, Request $request): RedirectResponse
    {
        $this->authorize('callNext', $queue);

        $user = $request->user();
        $this->queueService->callNext($queue->id, $user?->id);

        return redirect()->back();
    }
}
