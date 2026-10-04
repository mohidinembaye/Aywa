<?php

namespace Tests\Unit\Lifecycle;

use App\Enums\TicketStatus;
use App\Exceptions\InvalidTicketTransitionException;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Lifecycle\Exceptions\InvalidTicketTransition;
use App\Services\Lifecycle\TicketStateMachine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketStateMachineTest extends TestCase
{
    use RefreshDatabase;

    protected TicketStateMachine $stateMachine;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stateMachine = new TicketStateMachine();
    }

    public function test_can_transition_from_waiting_to_called(): void
    {
        $agent = User::factory()->create();
        $ticket = Ticket::factory()->waiting()->create();

        $this->assertTrue($this->stateMachine->canTransition($ticket, 'called'));

        $updated = $this->stateMachine->call($ticket, $agent->id);

        $this->assertEquals(TicketStatus::CALLED, $updated->status);
        $this->assertNotNull($updated->called_at);
        $this->assertEquals($agent->id, $updated->called_by);
    }

    public function test_can_transition_from_waiting_to_cancelled(): void
    {
        $ticket = Ticket::factory()->waiting()->create();

        $this->assertTrue($this->stateMachine->canTransition($ticket, 'cancelled'));

        $updated = $this->stateMachine->cancel($ticket, 'Usager a changé d\'avis');

        $this->assertEquals(TicketStatus::CANCELLED, $updated->status);
    }

    public function test_can_transition_from_called_to_serving(): void
    {
        $ticket = Ticket::factory()->called()->create();

        $this->assertTrue($this->stateMachine->canTransition($ticket, 'serving'));

        $updated = $this->stateMachine->startServing($ticket, 'agent-1');

        $this->assertEquals(TicketStatus::SERVING, $updated->status);
        $this->assertNotNull($updated->serving_at);
    }

    public function test_can_transition_from_called_to_absent(): void
    {
        $ticket = Ticket::factory()->called()->create();

        $this->assertTrue($this->stateMachine->canTransition($ticket, 'absent'));

        $updated = $this->stateMachine->markAbsent($ticket, 'agent-1');

        $this->assertEquals(TicketStatus::ABSENT, $updated->status);
    }

    public function test_can_transition_from_called_to_expired(): void
    {
        $ticket = Ticket::factory()->called()->create();

        $this->assertTrue($this->stateMachine->canTransition($ticket, 'expired'));

        $updated = $this->stateMachine->expire($ticket);

        $this->assertEquals(TicketStatus::EXPIRED, $updated->status);
    }

    public function test_can_transition_from_called_to_cancelled(): void
    {
        $ticket = Ticket::factory()->called()->create();

        $this->assertTrue($this->stateMachine->canTransition($ticket, 'cancelled'));

        $updated = $this->stateMachine->cancel($ticket);

        $this->assertEquals(TicketStatus::CANCELLED, $updated->status);
    }

    public function test_can_transition_from_serving_to_served(): void
    {
        $ticket = Ticket::factory()->serving()->create();

        $this->assertTrue($this->stateMachine->canTransition($ticket, 'served'));

        $updated = $this->stateMachine->completeServing($ticket, 'agent-1');

        $this->assertEquals(TicketStatus::SERVED, $updated->status);
        $this->assertNotNull($updated->served_at);
    }

    public function test_cannot_transition_from_waiting_directly_to_serving(): void
    {
        $ticket = Ticket::factory()->waiting()->create();

        $this->assertFalse($this->stateMachine->canTransition($ticket, 'serving'));

        $this->expectException(InvalidTicketTransitionException::class);
        $this->stateMachine->transition($ticket, 'serving');
    }

    public function test_cannot_transition_from_waiting_directly_to_served(): void
    {
        $ticket = Ticket::factory()->waiting()->create();

        $this->assertFalse($this->stateMachine->canTransition($ticket, 'served'));

        $this->expectException(InvalidTicketTransitionException::class);
        $this->stateMachine->transition($ticket, 'served');
    }

    public function test_cannot_transition_from_waiting_directly_to_absent(): void
    {
        $ticket = Ticket::factory()->waiting()->create();

        $this->assertFalse($this->stateMachine->canTransition($ticket, 'absent'));

        $this->expectException(InvalidTicketTransitionException::class);
        $this->stateMachine->transition($ticket, 'absent');
    }

    public function test_cannot_transition_from_serving_to_cancelled_or_absent(): void
    {
        $ticket = Ticket::factory()->serving()->create();

        $this->assertFalse($this->stateMachine->canTransition($ticket, 'cancelled'));
        $this->assertFalse($this->stateMachine->canTransition($ticket, 'absent'));
        $this->assertFalse($this->stateMachine->canTransition($ticket, 'waiting'));
        $this->assertFalse($this->stateMachine->canTransition($ticket, 'called'));

        $this->expectException(InvalidTicketTransition::class);
        $this->stateMachine->transition($ticket, 'cancelled');
    }

    public function test_final_states_are_strictly_protected_from_outgoing_transitions(): void
    {
        $finalStates = TicketStateMachine::FINAL_STATES;

        foreach ($finalStates as $finalState) {
            $ticket = Ticket::factory()->create([
                'status' => TicketStatus::from($finalState),
            ]);

            foreach (['waiting', 'called', 'serving', 'served', 'absent', 'cancelled', 'expired'] as $target) {
                $this->assertFalse(
                    $this->stateMachine->canTransition($ticket, $target),
                    "Final state {$finalState} should not transition to {$target}"
                );
            }

            try {
                $this->stateMachine->transition($ticket, 'waiting');
                $this->fail("Expected InvalidTicketTransition from {$finalState} to waiting");
            } catch (InvalidTicketTransitionException $e) {
                $this->assertStringContainsString($finalState, $e->getMessage());
            }
        }
    }
}
