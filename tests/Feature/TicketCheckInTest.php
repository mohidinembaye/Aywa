<?php

namespace Tests\Feature;

use App\Contracts\Services\TicketCheckInServiceInterface;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Events\TicketCheckedIn;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketCheckInService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketCheckInTest extends TestCase
{
    use RefreshDatabase;

    protected User $host;

    protected Organization $organization;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organization = Organization::create([
            'name' => 'Banque Test',
            'slug' => 'banque-test',
            'category' => 'banque',
            'category_label' => 'Banque & Finance',
            'address' => 'Dakar Plateau',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->establishment = Establishment::create([
            'organization_id' => $this->organization->id,
            'name' => 'Agence Centrale',
            'slug' => 'agence-centrale',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->host = User::create([
            'name' => 'Agent Hôte',
            'email' => 'hote@aywa.sn',
            'password' => 'secret123',
            'role' => UserRole::HOST,
            'organization_id' => $this->organization->id,
            'establishment_id' => $this->establishment->id,
        ]);

        $this->service = Service::create([
            'establishment_id' => $this->establishment->id,
            'name' => 'Caisse Rapide',
            'slug' => 'caisse-rapide',
            'prefix' => 'C',
            'default_duration_minutes' => 10,
            'is_active' => true,
        ]);

        $this->queue = Queue::create([
            'service_id' => $this->service->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC')->subHour(),
        ]);
    }

    /**
     * Vérifie la liaison de TicketCheckInServiceInterface dans le conteneur.
     */
    public function test_check_in_service_binding(): void
    {
        $service = app(TicketCheckInServiceInterface::class);

        $this->assertInstanceOf(TicketCheckInService::class, $service);
    }

    /**
     * Test de check-in manuel par tracking_code.
     */
    public function test_can_check_in_ticket_by_tracking_code(): void
    {
        Event::fake([TicketCheckedIn::class]);

        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-111',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $response = $this->actingAs($this->host)->postJson('/api/v1/tickets/check-in', [
            'code' => $ticket->tracking_code,
            'host_user_id' => $this->host->id,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'ticket_number' => 'C01',
                    'tracking_code' => 'AYWA-C01-111',
                    'presence_confirmed' => false,
                    'already_checked_in' => false,
                ],
            ]);

        $this->assertNotNull($ticket->fresh()->checked_in_at);
        $this->assertEquals($this->host->id, $ticket->fresh()->checked_in_by);

        Event::assertDispatched(TicketCheckedIn::class, function (TicketCheckedIn $e) use ($ticket) {
            return $e->ticket->id === $ticket->id && $e->hostUserId === (string) $this->host->id && ! $e->presenceConfirmed;
        });
    }

    /**
     * Test de check-in par scan QR contenant l'URL complète de tracking.
     */
    public function test_can_check_in_via_scanned_qr_url(): void
    {
        Event::fake([TicketCheckedIn::class]);

        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C02',
            'tracking_code' => 'AYWA-C02-222',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $scannedQrUrl = "http://localhost:8000/tickets/{$ticket->tracking_code}";

        $response = $this->actingAs($this->host)->postJson('/api/v1/tickets/check-in', [
            'code' => $scannedQrUrl,
            'host_user_id' => $this->host->id,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'ticket_number' => 'C02',
                    'tracking_code' => 'AYWA-C02-222',
                ],
            ]);

        $this->assertNotNull($ticket->fresh()->checked_in_at);
    }

    /**
     * Test d'idempotence : un second scan ne produit aucune modification ni réémission d'événement.
     */
    public function test_check_in_is_idempotent(): void
    {
        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C03',
            'tracking_code' => 'AYWA-C03-333',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
            'checked_in_at' => Carbon::now('UTC')->subMinutes(5),
            'checked_in_by' => $this->host->id,
        ]);

        Event::fake([TicketCheckedIn::class]);

        $response = $this->actingAs($this->host)->postJson('/api/v1/tickets/check-in', [
            'code' => $ticket->tracking_code,
            'host_user_id' => $this->host->id,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'already_checked_in' => true,
                ],
            ]);

        // L'événement ne doit PAS être re-déclenché
        Event::assertNotDispatched(TicketCheckedIn::class);
    }

    /**
     * Test de confirmation automatique de présence si le ticket est déjà CALLED lors du scan.
     */
    public function test_check_in_confirms_presence_if_ticket_already_called(): void
    {
        Event::fake([TicketCheckedIn::class]);

        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C04',
            'tracking_code' => 'AYWA-C04-444',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::CALLED,
            'joined_at' => Carbon::now('UTC')->subMinutes(20),
            'called_at' => Carbon::now('UTC')->subMinutes(2),
        ]);

        $response = $this->actingAs($this->host)->postJson('/api/v1/tickets/check-in', [
            'code' => $ticket->tracking_code,
            'host_user_id' => $this->host->id,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'ticket_number' => 'C04',
                    'presence_confirmed' => true,
                ],
            ]);

        $fresh = $ticket->fresh();
        $this->assertNotNull($fresh->checked_in_at);
        $this->assertNotNull($fresh->presence_confirmed_at);

        Event::assertDispatched(TicketCheckedIn::class, function (TicketCheckedIn $e) use ($ticket) {
            return $e->ticket->id === $ticket->id && $e->presenceConfirmed === true;
        });
    }

    /**
     * Test de rejet d'un ticket déjà clôturé (SERVED, ABSENT, CANCELLED).
     */
    public function test_cannot_check_in_terminal_ticket(): void
    {
        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C05',
            'tracking_code' => 'AYWA-C05-555',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::SERVED,
            'joined_at' => Carbon::now('UTC')->subMinutes(40),
            'served_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $response = $this->actingAs($this->host)->postJson('/api/v1/tickets/check-in', [
            'code' => $ticket->tracking_code,
            'host_user_id' => $this->host->id,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
            ]);
    }

    /**
     * Test de l'endpoint d'obtention de l'URL du QR Code déléguant à QrCodeService.
     */
    public function test_get_ticket_qrcode_endpoint_delegates_to_qrcode_service(): void
    {
        Storage::fake('minio');

        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C06',
            'tracking_code' => 'AYWA-C06-666',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $response = $this->getJson("/api/v1/tickets/{$ticket->tracking_code}/qrcode");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'ticket_number' => 'C06',
                    'tracking_code' => 'AYWA-C06-666',
                    'qr_code_path' => 'qrcodes/AYWA-C06-666.svg',
                ],
            ]);

        Storage::disk('minio')->assertExists('qrcodes/AYWA-C06-666.svg');
    }
}
