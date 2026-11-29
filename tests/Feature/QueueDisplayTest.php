<?php

namespace Tests\Feature;

use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Models\Establishment;
use App\Models\NotificationPreference;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QueueDisplayTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $organization;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organization = Organization::create([
            'name' => 'Hôpital Principal',
            'slug' => 'hopital-principal',
            'category' => 'sante',
            'address' => 'Avenue Nelson Mandela',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->establishment = Establishment::create([
            'organization_id' => $this->organization->id,
            'name' => 'Pavillon A',
            'slug' => 'pavillon-a',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->service = Service::create([
            'establishment_id' => $this->establishment->id,
            'name' => 'Consultations Générales',
            'slug' => 'consultations-generales',
            'prefix' => 'H',
            'default_duration_minutes' => 12,
            'is_active' => true,
        ]);

        $this->queue = Queue::create([
            'service_id' => $this->service->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC')->subHours(2),
        ]);

        QueueSetting::create([
            'queue_id' => $this->queue->id,
            'alert_threshold_imminent' => 1,
            'alert_threshold_preparing' => 3,
            'alert_threshold_approaching' => 5,
        ]);
    }

    /**
     * Vérifie l'accessibilité HTTP et le code 200 de la page d'affichage TV / Kiosk.
     */
    public function test_queue_display_page_is_accessible_and_returns_ok(): void
    {
        $response = $this->get(route('queues.display', ['queue' => $this->queue->id]));

        $response->assertStatus(200);
    }

    /**
     * Vérifie que le contrôleur rend la vue queues.display avec les données attendues.
     */
    public function test_queue_display_renders_correct_view_and_view_data(): void
    {
        $response = $this->get(route('queues.display', ['queue' => $this->queue->id]));

        $response->assertStatus(200);
        $response->assertViewIs('queues.display');
        $response->assertViewHas('queue', fn ($q) => $q->id === $this->queue->id);
        $response->assertViewHas('snapshot');
    }

    /**
     * Vérifie la présence des données du snapshot sur l'écran (service, organisation, ticket appelé, prochains tickets).
     */
    public function test_queue_display_contains_snapshot_data(): void
    {
        // 1 ticket appelé
        Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'H01',
            'tracking_code' => 'AYWA-H01-CALL',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::CALLED,
            'joined_at' => Carbon::now('UTC')->subMinutes(25),
            'called_at' => Carbon::now('UTC')->subMinutes(2),
        ]);

        // 2 tickets en attente
        Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'H02',
            'tracking_code' => 'AYWA-H02-WAIT',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(15),
        ]);

        Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'H03',
            'tracking_code' => 'AYWA-H03-WAIT',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $response = $this->get(route('queues.display', ['queue' => $this->queue->id]));

        $response->assertStatus(200);
        // Organisation et Service
        $response->assertSee('Hôpital Principal');
        $response->assertSee('Consultations Générales');
        // Ticket appelé
        $response->assertSee('H01');
        // Prochains tickets
        $response->assertSee('H02');
        $response->assertSee('H03');
        // Indicateur d'écoute et d'endpoint API
        $response->assertSee('queues.');
        $response->assertSee($this->queue->id);
        $response->assertSee('/api/v1/queues/');
        $response->assertSee('/snapshot');
    }

    /**
     * Vérifie l'absence absolue de données personnelles (zéro PII) sur l'écran public.
     */
    public function test_queue_display_contains_zero_pii(): void
    {
        $sensitiveEmail = 'patient.confidentiel@example.sn';

        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'H10',
            'tracking_code' => 'AYWA-H10-CONF',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::CALLED,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
            'called_at' => Carbon::now('UTC')->subMinute(),
        ]);

        NotificationPreference::create([
            'ticket_id' => $ticket->id,
            'channel' => NotificationChannel::EMAIL,
            'destination' => $sensitiveEmail,
        ]);

        $response = $this->get(route('queues.display', ['queue' => $this->queue->id]));

        $response->assertStatus(200);
        $response->assertDontSee($sensitiveEmail);
        $response->assertDontSee('patient.confidentiel');
    }

    /**
     * Vérifie qu'une 404 est retournée si la file d'attente n'existe pas.
     */
    public function test_queue_display_returns_404_for_nonexistent_queue(): void
    {
        $response = $this->get('/queues/00000000-0000-0000-0000-000000000000/display');

        $response->assertStatus(404);
    }
}
