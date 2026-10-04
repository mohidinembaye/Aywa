<?php

namespace Tests\Feature\Scheduler;

use App\Enums\TicketStatus;
use App\Jobs\GenerateDailyReportJob;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue as QueueFacade;
use Tests\TestCase;

class DailyReportCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_displays_daily_report_table_for_queues(): void
    {
        $organization = Organization::factory()->create(['name' => 'Senegal Poste']);
        $establishment = Establishment::factory()->create([
            'organization_id' => $organization->id,
            'name' => 'Agence Centrale',
        ]);
        $service = Service::factory()->create([
            'establishment_id' => $establishment->id,
            'name' => 'Courrier Express',
        ]);

        $today = Carbon::today('UTC')->toDateString();

        $queue = Queue::factory()->create([
            'service_id' => $service->id,
            'date' => $today,
            'status' => 'open',
        ]);

        Ticket::factory()->create([
            'queue_id' => $queue->id,
            'status' => TicketStatus::SERVED,
            'joined_at' => Carbon::now('UTC')->subMinutes(20),
            'called_at' => Carbon::now('UTC')->subMinutes(15),
            'serving_at' => Carbon::now('UTC')->subMinutes(15),
            'served_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        Ticket::factory()->create([
            'queue_id' => $queue->id,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        \Illuminate\Support\Facades\Artisan::call("aywa:daily-report", ['--date' => $today]);
        $output = \Illuminate\Support\Facades\Artisan::output();

        $this->assertStringContainsString('RAPPORT JOURNALIER AYWA', $output);
        $this->assertStringContainsString('Courrier Express', $output);
        $this->assertStringContainsString('Senegal Poste', $output);
    }

    public function test_async_option_dispatches_daily_report_job(): void
    {
        QueueFacade::fake();

        $this->artisan('aywa:daily-report --async')
            ->assertExitCode(0);

        QueueFacade::assertPushed(GenerateDailyReportJob::class);
    }
}
