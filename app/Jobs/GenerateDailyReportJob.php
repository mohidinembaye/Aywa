<?php

namespace App\Jobs;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Models\Queue;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateDailyReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [10, 60, 300];

    public function __construct(
        public ?string $targetDate = null
    ) {}

    public function handle(
        QueueRepositoryInterface $queueRepository,
        TicketRepositoryInterface $ticketRepository
    ): array {
        $date = $this->targetDate ? Carbon::parse($this->targetDate)->toDateString() : Carbon::today('UTC')->toDateString();
        $queues = $queueRepository->getOpenQueuesForDate($date);

        if ($queues->isEmpty()) {
            $queues = Queue::with(['service.establishment.organization', 'setting'])
                ->whereDate('date', $date)
                ->get();
        }

        $report = [];

        foreach ($queues as $queue) {
            $metrics = $ticketRepository->getDailyMetricsForQueue($queue->id, $date);
            $report[] = [
                'queue_id' => $queue->id,
                'organization' => $queue->service?->establishment?->organization?->name ?? 'N/A',
                'service' => $queue->service?->name ?? 'N/A',
                'date' => $date,
                'metrics' => $metrics,
            ];
        }

        Log::info("GenerateDailyReportJob: Rapport généré pour {$date} sur " . count($report) . " file(s).", [
            'date' => $date,
            'queues_count' => count($report),
        ]);

        return $report;
    }
}
