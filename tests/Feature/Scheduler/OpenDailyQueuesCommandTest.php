<?php

namespace Tests\Feature\Scheduler;

use App\Jobs\OpenDailyQueuesJob;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue as QueueFacade;
use Tests\TestCase;

class OpenDailyQueuesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_opens_daily_queues_for_active_services(): void
    {
        $organization = Organization::factory()->create();
        $establishment = Establishment::factory()->create(['organization_id' => $organization->id]);
        $service = Service::factory()->create([
            'establishment_id' => $establishment->id,
            'is_active' => true,
        ]);

        $today = Carbon::today('UTC')->toDateString();

        $this->artisan("aywa:open-daily-queues --date={$today}")
            ->assertExitCode(0);

        $this->assertDatabaseHas('queues', [
            'service_id' => $service->id,
            'date' => $today,
            'status' => 'open',
        ]);
    }

    public function test_it_is_strictly_idempotent_and_does_not_duplicate_queues(): void
    {
        $organization = Organization::factory()->create();
        $establishment = Establishment::factory()->create(['organization_id' => $organization->id]);
        $service = Service::factory()->create([
            'establishment_id' => $establishment->id,
            'is_active' => true,
        ]);

        $today = Carbon::today('UTC')->toDateString();

        // 1ère exécution
        $this->artisan("aywa:open-daily-queues --date={$today}")
            ->assertExitCode(0);

        $initialCount = Queue::where('service_id', $service->id)->where('date', $today)->count();
        $this->assertEquals(1, $initialCount);

        // 2ème exécution (idempotence)
        $this->artisan("aywa:open-daily-queues --date={$today}")
            ->assertExitCode(0);

        $this->assertEquals(1, Queue::where('service_id', $service->id)->where('date', $today)->count());
    }

    public function test_it_closes_queues_from_previous_days(): void
    {
        $organization = Organization::factory()->create();
        $establishment = Establishment::factory()->create(['organization_id' => $organization->id]);
        $service = Service::factory()->create([
            'establishment_id' => $establishment->id,
            'is_active' => true,
        ]);

        $yesterday = Carbon::yesterday('UTC')->toDateString();
        $today = Carbon::today('UTC')->toDateString();

        $pastQueue = Queue::factory()->create([
            'service_id' => $service->id,
            'date' => $yesterday,
            'status' => 'open',
        ]);

        $this->artisan("aywa:open-daily-queues --date={$today}")
            ->assertExitCode(0);

        $pastQueue->refresh();
        $this->assertEquals('closed', $pastQueue->status);
    }

    public function test_async_option_dispatches_background_job(): void
    {
        QueueFacade::fake();

        $this->artisan('aywa:open-daily-queues --async')
            ->assertExitCode(0);

        QueueFacade::assertPushed(OpenDailyQueuesJob::class);
    }
}
