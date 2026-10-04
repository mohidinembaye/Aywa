<?php

namespace Tests\Feature;

use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Events\TicketAbsent;
use App\Events\TicketCalled;
use App\Events\TicketCancelled;
use App\Events\TicketCheckedIn;
use App\Events\TicketCreated;
use App\Events\TicketServed;
use App\Events\TicketServing;
use App\Models\AuditLog;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuditSubscriberTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $org;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected User $agent;

    protected User $host;

    protected function setUp(): void
    {
        parent::setUp();

        $this->org = Organization::create([
            'name' => 'Banque Nationale AYWA',
            'slug' => 'banque-nationale-aywa',
            'category' => 'banque',
            'address' => 'Avenue Roume, Dakar',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->establishment = Establishment::create([
            'organization_id' => $this->org->id,
            'name' => 'Agence Centrale',
            'slug' => 'agence-centrale',
            'is_active' => true,
        ]);

        $this->service = Service::create([
            'establishment_id' => $this->establishment->id,
            'name' => 'Guichet Versements',
            'slug' => 'guichet-versements',
            'prefix' => 'V',
            'is_active' => true,
        ]);

        $this->queue = Queue::create([
            'service_id' => $this->service->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);

        $this->agent = User::create([
            'name' => 'Agent Diop',
            'email' => 'diop.agent@aywa.sn',
            'password' => bcrypt('secret123'),
            'role' => UserRole::AGENT,
            'organization_id' => $this->org->id,
            'establishment_id' => $this->establishment->id,
        ]);

        $this->host = User::create([
            'name' => 'Hôte Ndiaye',
            'email' => 'ndiaye.host@aywa.sn',
            'password' => bcrypt('secret123'),
            'role' => UserRole::HOST,
            'organization_id' => $this->org->id,
            'establishment_id' => $this->establishment->id,
        ]);
    }

    protected function createTestTicket(TicketSource $source = TicketSource::ONLINE, ?string $createdBy = null): Ticket
    {
        return Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'V01',
            'tracking_code' => 'AYWA-V01-'.strtoupper(Str::random(4)),
            'source' => $source,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
            'created_by' => $createdBy,
        ]);
    }

    /**
     * Vérifie l'audit lors de la création d'un ticket en ligne anonyme (user_id = null).
     */
    public function test_audit_records_ticket_created_event_for_online_creation_anonymously(): void
    {
        $ticket = $this->createTestTicket(TicketSource::ONLINE);

        TicketCreated::dispatch($ticket);

        $log = AuditLog::where('action', 'ticket.created')
            ->where('entity_id', $ticket->id)
            ->first();

        $this->assertNotNull($log, 'Une entrée d\'audit doit être consignée lors de TicketCreated.');
        $this->assertEquals('ticket', $log->entity_type);
        $this->assertNull($log->user_id, 'Une création en ligne anonyme doit consigner un user_id null.');
        $this->assertEquals($this->org->id, $log->organization_id, 'L\'organisation doit être résolue depuis le ticket.');
        $this->assertNull($log->old_values, 'old_values doit être null pour une création.');
        $this->assertEquals('V01', $log->new_values['number']);
        $this->assertEquals(TicketSource::ONLINE->value, $log->new_values['source']);
        $this->assertEquals(TicketStatus::WAITING->value, $log->new_values['status']);
        $this->assertEquals($this->queue->id, $log->new_values['queue_id']);
        $this->assertInstanceOf(CarbonInterface::class, $log->created_at);
    }

    /**
     * Vérifie l'audit lors de la création d'un ticket sur place par un Hôte (created_by consigné).
     */
    public function test_audit_records_ticket_created_event_for_onsite_creation_by_host(): void
    {
        $ticket = $this->createTestTicket(TicketSource::ONSITE, $this->host->id);

        TicketCreated::dispatch($ticket);

        $log = AuditLog::where('action', 'ticket.created')
            ->where('entity_id', $ticket->id)
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals($this->host->id, $log->user_id, 'L\'identifiant de l\'hôte doit être consigné dans user_id.');
        $this->assertEquals($this->org->id, $log->organization_id);
        $this->assertEquals(TicketSource::ONSITE->value, $log->new_values['source']);
    }

    /**
     * Vérifie l'audit lors de l'appel d'un ticket par un Agent.
     */
    public function test_audit_records_ticket_called_event_with_agent_and_counter(): void
    {
        $ticket = $this->createTestTicket();

        TicketCalled::dispatch($ticket, $this->agent->id, 'Guichet 2');

        $log = AuditLog::where('action', 'ticket.called')
            ->where('entity_id', $ticket->id)
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals($this->agent->id, $log->user_id);
        $this->assertEquals($this->org->id, $log->organization_id);
        $this->assertEquals(['status' => 'waiting'], $log->old_values);
        $this->assertEquals('called', $log->new_values['status']);
        $this->assertEquals($this->agent->id, $log->new_values['agent_id']);
        $this->assertEquals('Guichet 2', $log->new_values['counter']);
    }

    /**
     * Vérifie l'audit lors des étapes serving et served.
     */
    public function test_audit_records_ticket_serving_and_served_events(): void
    {
        $ticket = $this->createTestTicket();
        $ticket->called_by = $this->agent->id;
        $ticket->serving_at = Carbon::now('UTC');
        $ticket->save();

        TicketServing::dispatch($ticket);

        $servingLog = AuditLog::where('action', 'ticket.serving')
            ->where('entity_id', $ticket->id)
            ->first();

        $this->assertNotNull($servingLog);
        $this->assertEquals($this->agent->id, $servingLog->user_id);
        $this->assertEquals(['status' => 'called'], $servingLog->old_values);
        $this->assertEquals('serving', $servingLog->new_values['status']);

        $ticket->served_at = Carbon::now('UTC');
        $ticket->save();

        TicketServed::dispatch($ticket);

        $servedLog = AuditLog::where('action', 'ticket.served')
            ->where('entity_id', $ticket->id)
            ->first();

        $this->assertNotNull($servedLog);
        $this->assertEquals($this->agent->id, $servedLog->user_id);
        $this->assertEquals(['status' => 'serving'], $servedLog->old_values);
        $this->assertEquals('served', $servedLog->new_values['status']);
    }

    /**
     * Vérifie l'audit lors du signalement d'un usager absent avec motif.
     */
    public function test_audit_records_ticket_absent_event_with_reason(): void
    {
        $ticket = $this->createTestTicket();
        $ticket->called_by = $this->agent->id;
        $ticket->save();

        TicketAbsent::dispatch($ticket, 'Usager non présenté après trois appels');

        $log = AuditLog::where('action', 'ticket.absent')
            ->where('entity_id', $ticket->id)
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals($this->agent->id, $log->user_id);
        $this->assertEquals(['status' => 'called'], $log->old_values);
        $this->assertEquals('absent', $log->new_values['status']);
        $this->assertEquals('Usager non présenté après trois appels', $log->new_values['reason']);
    }

    /**
     * Vérifie l'audit lors de l'annulation d'un ticket.
     */
    public function test_audit_records_ticket_cancelled_event(): void
    {
        $ticket = $this->createTestTicket();

        TicketCancelled::dispatch($ticket, 'Annulation par l\'usager');

        $log = AuditLog::where('action', 'ticket.cancelled')
            ->where('entity_id', $ticket->id)
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals(['status' => 'waiting'], $log->old_values);
        $this->assertEquals('cancelled', $log->new_values['status']);
        $this->assertEquals('Annulation par l\'usager', $log->new_values['reason']);
    }

    /**
     * Vérifie l'audit lors du check-in d'un ticket (scan QR par hôte).
     */
    public function test_audit_records_ticket_checked_in_event(): void
    {
        $ticket = $this->createTestTicket();

        TicketCheckedIn::dispatch($ticket, $this->host->id, true);

        $log = AuditLog::where('action', 'ticket.checked_in')
            ->where('entity_id', $ticket->id)
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals($this->host->id, $log->user_id);
        $this->assertEquals(['checked_in_at' => null, 'presence_confirmed' => false], $log->old_values);
        $this->assertEquals($this->host->id, $log->new_values['checked_in_by']);
        $this->assertTrue($log->new_values['presence_confirmed']);
    }

    /**
     * Vérifie l'absence totale de secrets, mots de passe ou tokens dans les logs d'audit (Règle RGPD).
     */
    public function test_audit_never_stores_sensitive_credentials_or_tokens(): void
    {
        $ticket = $this->createTestTicket();
        TicketCalled::dispatch($ticket, $this->agent->id, 'Guichet 1');

        $logs = AuditLog::all();

        foreach ($logs as $log) {
            $allValues = array_merge($log->old_values ?? [], $log->new_values ?? []);
            foreach (array_keys($allValues) as $key) {
                $this->assertStringNotContainsStringIgnoringCase('password', $key);
                $this->assertStringNotContainsStringIgnoringCase('token', $key);
                $this->assertStringNotContainsStringIgnoringCase('secret', $key);
                $this->assertStringNotContainsStringIgnoringCase('credential', $key);
            }
        }
    }

    /**
     * Vérifie que si l'organisation n'est pas identifiable de manière fiable, elle reste null (pas de devinette).
     */
    public function test_audit_sets_organization_id_to_null_when_not_resolvable(): void
    {
        // Ticket détaché sans relations en base
        $detachedTicket = new Ticket;
        $detachedTicket->id = (string) Str::uuid();
        $detachedTicket->number = 'X99';
        $detachedTicket->source = TicketSource::ONLINE;
        $detachedTicket->status = TicketStatus::WAITING;
        $detachedTicket->queue_id = (string) Str::uuid(); // UUID non existant en base

        TicketCreated::dispatch($detachedTicket);

        $log = AuditLog::where('action', 'ticket.created')
            ->where('entity_id', $detachedTicket->id)
            ->first();

        $this->assertNotNull($log);
        $this->assertNull($log->organization_id, 'L\'organisation ne doit pas être inventée si elle n\'est pas trouvable.');
    }
}
