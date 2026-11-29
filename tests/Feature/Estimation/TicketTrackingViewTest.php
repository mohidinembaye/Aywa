<?php

namespace Tests\Feature\Estimation;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Enums\NotificationChannel;
use App\Enums\TicketStatus;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTrackingViewTest extends TestCase
{
    use RefreshDatabase;

    protected Queue $queue;

    protected Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);

        $org = Organization::factory()->create();
        $establishment = Establishment::factory()->create(['organization_id' => $org->id]);
        $this->service = Service::factory()->create([
            'establishment_id' => $establishment->id,
            'default_duration_minutes' => 12,
        ]);

        $this->queue = Queue::factory()->create([
            'service_id' => $this->service->id,
        ]);
    }

    public function test_user_can_view_tracking_page_with_live_estimate(): void
    {
        // 2 tickets en attente devant
        Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'E01',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);
        Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'E02',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(8),
        ]);

        // Mon ticket (3ème dans la file)
        $myTicket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'E03',
            'tracking_code' => 'AYWA-E03-TRACK',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(2),
        ]);

        $response = $this->get(route('tickets.tracking.show', $myTicket->tracking_code));

        $response->assertOk();
        $response->assertSee('E03');
        $response->assertSee('AYWA-E03-TRACK');
        $response->assertSee('3'); // Position
        $response->assertSee('2'); // Devant vous
        $response->assertSee('24'); // 2 * 12 min
    }

    public function test_user_can_update_notification_preferences_via_web_form(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'E04',
            'tracking_code' => 'AYWA-E04-PREF',
            'status' => TicketStatus::WAITING,
        ]);

        $response = $this->post(route('tickets.tracking.preferences', $ticket->tracking_code), [
            'channel' => 'email',
            'destination' => 'usager@aywa.sn',
        ]);

        $response->assertRedirect(route('tickets.tracking.show', $ticket->tracking_code));
        $response->assertSessionHas('success');

        $prefRepo = app(NotificationPreferenceRepositoryInterface::class);
        $pref = $prefRepo->findByTicketId($ticket->id);

        $this->assertNotNull($pref);
        $this->assertEquals(NotificationChannel::EMAIL, $pref->channel);
        $this->assertEquals('usager@aywa.sn', $pref->destination);
    }

    public function test_validation_fails_when_destination_missing_for_email_channel(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'tracking_code' => 'AYWA-E05-VAL',
        ]);

        $response = $this->post(route('tickets.tracking.preferences', $ticket->tracking_code), [
            'channel' => 'email',
            'destination' => '',
        ]);

        $response->assertSessionHasErrors(['destination']);
    }

    public function test_api_v1_returns_estimate_json(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'E06',
            'tracking_code' => 'AYWA-E06-API',
            'status' => TicketStatus::WAITING,
        ]);

        $response = $this->getJson("/api/v1/tickets/{$ticket->tracking_code}/estimate");

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'ticket' => ['number', 'tracking_code', 'status'],
            'estimate' => [
                'position',
                'waiting_before',
                'estimated_wait_minutes',
                'confidence_level',
                'active_counters_count',
            ],
        ]);
        $response->assertJsonPath('ticket.number', 'E06');
        $response->assertJsonPath('estimate.position', 1);
    }

    public function test_api_v1_updates_preferences_json(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'tracking_code' => 'AYWA-E07-API',
        ]);

        $response = $this->postJson("/api/v1/tickets/{$ticket->tracking_code}/preferences", [
            'channel' => 'email',
            'destination' => 'api.usager@aywa.sn',
        ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('preference.channel', 'email');
        $response->assertJsonPath('preference.destination', 'api.usager@aywa.sn');
    }
}
