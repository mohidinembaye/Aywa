<?php

namespace Tests\Feature;

use App\Data\CreateTicketData;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Repositories\EloquentTicketRepository;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketCreationTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $orgA;

    protected Organization $orgB;

    protected Establishment $estA;

    protected Establishment $estB;

    protected Service $serviceA;

    protected Service $serviceB;

    protected Queue $queueA;

    protected Queue $queueB;

    protected User $hostA;

    protected User $hostB;

    protected function setUp(): void
    {
        parent::setUp();

        // Organisation A
        $this->orgA = Organization::create([
            'name' => 'Banque Atlantique',
            'slug' => 'banque-atlantique',
            'category' => 'banque',
            'address' => 'Dakar Plateau',
        ]);

        $this->estA = Establishment::create([
            'organization_id' => $this->orgA->id,
            'name' => 'Agence Plateau',
            'slug' => 'agence-plateau',
        ]);

        $this->serviceA = Service::create([
            'establishment_id' => $this->estA->id,
            'name' => 'Opérations Rapides',
            'slug' => 'operations-rapides',
            'prefix' => 'A',
            'is_active' => true,
        ]);

        $this->queueA = Queue::create([
            'service_id' => $this->serviceA->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);

        $this->hostA = User::create([
            'name' => 'Moussa Hôte A',
            'email' => 'moussa.host@atlantique.sn',
            'password' => bcrypt('secret123'),
            'role' => UserRole::HOST,
            'organization_id' => $this->orgA->id,
            'establishment_id' => $this->estA->id,
        ]);

        // Organisation B
        $this->orgB = Organization::create([
            'name' => 'Hôpital Principal',
            'slug' => 'hopital-principal',
            'category' => 'sante',
            'address' => 'Dakar Fann',
        ]);

        $this->estB = Establishment::create([
            'organization_id' => $this->orgB->id,
            'name' => 'Pavillon Central',
            'slug' => 'pavillon-central',
        ]);

        $this->serviceB = Service::create([
            'establishment_id' => $this->estB->id,
            'name' => 'Urgences Pédiatriques',
            'slug' => 'urgences-pediatriques',
            'prefix' => 'U',
            'is_active' => true,
        ]);

        $this->queueB = Queue::create([
            'service_id' => $this->serviceB->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);

        $this->hostB = User::create([
            'name' => 'Awa Hôte B',
            'email' => 'awa.host@hopital.sn',
            'password' => bcrypt('secret123'),
            'role' => UserRole::HOST,
            'organization_id' => $this->orgB->id,
            'establishment_id' => $this->estB->id,
        ]);
    }

    /**
     * Parcours Web usager en ligne : formulaire -> création -> redirection vers Suivre mon ticket.
     */
    public function test_online_ticket_creation_flow_from_web(): void
    {
        $response = $this->post('/tickets', [
            'service_id' => $this->serviceA->id,
            'source' => 'online',
            'channel' => 'none',
        ]);

        $ticket = Ticket::where('queue_id', $this->queueA->id)->first();
        $this->assertNotNull($ticket);

        $response->assertRedirect(route('tickets.show', ['tracking_code' => $ticket->tracking_code]));

        // Consultation de la page de suivi
        $viewResponse = $this->get(route('tickets.show', ['tracking_code' => $ticket->tracking_code]));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee($ticket->number);
        $viewResponse->assertSee($ticket->tracking_code);
        $viewResponse->assertSee('En attente');
    }

    public function test_ticket_creation_form_only_lists_services_with_an_open_queue_today(): void
    {
        $closedService = Service::factory()->for($this->estA)->create([
            'name' => 'Service fermé',
            'slug' => 'service-ferme',
        ]);
        Queue::factory()->for($closedService)->create([
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'closed',
        ]);

        $response = $this->get(route('tickets.create', ['service_id' => $closedService->id]));

        $response->assertOk();
        $response->assertSee($this->serviceA->name);
        $response->assertDontSee($closedService->name);
    }

    public function test_ticket_creation_form_explains_when_no_service_is_open(): void
    {
        $this->queueA->update(['status' => 'closed']);
        $this->queueB->update(['status' => 'closed']);

        $response = $this->get(route('tickets.create'));

        $response->assertOk();
        $response->assertSee('Aucun service n’est ouvert pour le moment.');
        $response->assertSee('Consulter le catalogue');
    }

    public function test_host_ticket_form_only_lists_open_services_in_its_organization(): void
    {
        $closedService = Service::factory()->for($this->estA)->create([
            'name' => 'Service fermé sur place',
            'slug' => 'service-ferme-sur-place',
        ]);
        Queue::factory()->for($closedService)->create([
            'status' => 'closed',
        ]);

        $response = $this->actingAs($this->hostA)->get(route('host.tickets.create'));

        $response->assertOk();
        $response->assertSee($this->serviceA->name);
        $response->assertDontSee($closedService->name);
        $response->assertDontSee($this->serviceB->name);
    }

    /**
     * Vérifie la création d'un ticket sur place par un Hôte (Espace Hôte).
     */
    public function test_onsite_ticket_creation_by_host(): void
    {
        $response = $this->actingAs($this->hostA)->post('/host/tickets', [
            'service_id' => $this->serviceA->id,
            'channel' => 'none',
        ]);

        $ticket = Ticket::where('created_by', $this->hostA->id)->first();

        $this->assertNotNull($ticket);
        $this->assertEquals(TicketSource::ONSITE, $ticket->source);
        $response->assertRedirect(route('tickets.show', ['tracking_code' => $ticket->tracking_code]));
    }

    /**
     * Vérifie qu'un ticket onsite rejoint la même file que le ticket online.
     */
    public function test_onsite_ticket_joins_same_queue_as_online_ticket(): void
    {
        // 1. Création en ligne
        $this->post('/tickets', [
            'service_id' => $this->serviceA->id,
            'source' => 'online',
        ]);

        // 2. Création sur place
        $this->actingAs($this->hostA)->post('/host/tickets', [
            'service_id' => $this->serviceA->id,
        ]);

        $tickets = Ticket::where('queue_id', $this->queueA->id)->orderBy('created_at')->get();

        $this->assertCount(2, $tickets);
        $this->assertEquals($this->queueA->id, $tickets[0]->queue_id);
        $this->assertEquals($this->queueA->id, $tickets[1]->queue_id);
        $this->assertEquals(TicketSource::ONLINE, $tickets[0]->source);
        $this->assertEquals(TicketSource::ONSITE, $tickets[1]->source);
        $this->assertEquals('A1', $tickets[0]->number);
        $this->assertEquals('A2', $tickets[1]->number);
    }

    /**
     * Vérifie que l'Hôte conserve son identifiant dans created_by.
     */
    public function test_host_id_is_recorded_in_created_by_for_onsite_ticket(): void
    {
        $this->actingAs($this->hostA)->post('/host/tickets', [
            'service_id' => $this->serviceA->id,
        ]);

        $ticket = Ticket::latest('created_at')->first();

        $this->assertEquals($this->hostA->id, $ticket->created_by);
        $this->assertEquals($this->hostA->name, $ticket->creator->name);
    }

    /**
     * Vérifie qu'un Hôte d'une autre organisation voulant créer un ticket reçoit HTTP 403.
     */
    public function test_host_from_different_organization_receives_403(): void
    {
        // L'hôte A (Banque) tente de créer un ticket pour le service B (Hôpital)
        $response = $this->actingAs($this->hostA)->post('/host/tickets', [
            'service_id' => $this->serviceB->id,
        ]);

        $response->assertStatus(403);
    }

    /**
     * Vérifie que la génération des numéros ne crée aucun doublon sous lock / transactions.
     */
    public function test_ticket_numbering_sequential_and_no_duplicates_under_transaction_lock(): void
    {
        $repo = app(EloquentTicketRepository::class);

        $numbers = [];
        for ($i = 0; $i < 10; $i++) {
            $ticket = $repo->create(new CreateTicketData(
                queueId: $this->queueA->id,
                source: TicketSource::ONLINE,
            ));
            $numbers[] = $ticket->number;
        }

        $this->assertCount(10, $numbers);
        $this->assertCount(10, array_unique($numbers), 'Tous les numéros de tickets générés doivent être strictement uniques.');
        $this->assertEquals(['A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'A7', 'A8', 'A9', 'A10'], $numbers);
    }

    /**
     * Vérifie que le tracking code est aléatoire et n'est pas simplement dérivé du numéro (ex: pas AYWA-A1).
     */
    public function test_tracking_code_is_random_and_not_derived_from_number(): void
    {
        $repo = app(EloquentTicketRepository::class);

        $ticket = $repo->create(new CreateTicketData(
            queueId: $this->queueA->id,
            source: TicketSource::ONLINE,
        ));

        $this->assertNotEmpty($ticket->tracking_code);
        $this->assertStringStartsWith('AYWA-', $ticket->tracking_code);

        // Règle 6 : Interdiction de déduire simplement le code du numéro (ex: A1 -> AYWA-A1)
        $this->assertFalse(
            str_contains($ticket->tracking_code, $ticket->number),
            "Le tracking code [{$ticket->tracking_code}] ne doit pas contenir ou être déduit du numéro [{$ticket->number}]."
        );
    }

    /**
     * Vérifie l'annulation d'un ticket en ligne par son propriétaire avec son tracking_code.
     */
    public function test_ticket_cancellation_flow_by_owner(): void
    {
        $this->post('/tickets', [
            'service_id' => $this->serviceA->id,
        ]);

        $ticket = Ticket::first();
        $this->assertEquals(TicketStatus::WAITING, $ticket->status);

        $response = $this->post(route('tickets.cancel', ['tracking_code' => $ticket->tracking_code]), [
            'reason' => 'Empêchement imprévu',
        ]);

        $response->assertRedirect(route('tickets.show', ['tracking_code' => $ticket->tracking_code]));

        $ticket->refresh();
        $this->assertEquals(TicketStatus::CANCELLED, $ticket->status);
    }
}
