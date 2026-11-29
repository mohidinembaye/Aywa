<?php

namespace Tests\Unit\Notifications;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Contracts\Services\NotificationGatewayInterface;
use App\Enums\NotificationChannel;
use App\Enums\TicketStatus;
use App\Mail\TicketNotificationMail;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Services\Notifications\Drivers\EmailNotificationDriver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotificationGatewayTest extends TestCase
{
    use RefreshDatabase;

    protected NotificationGatewayInterface $gateway;

    protected NotificationPreferenceRepositoryInterface $prefRepository;

    protected Ticket $ticket;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gateway = $this->app->make(NotificationGatewayInterface::class);
        $this->prefRepository = $this->app->make(NotificationPreferenceRepositoryInterface::class);

        $service = Service::factory()->create();
        $queue = Queue::factory()->create(['service_id' => $service->id]);
        $this->ticket = Ticket::factory()->create([
            'queue_id' => $queue->id,
            'number' => 'A42',
            'tracking_code' => 'AYWA-A42-TEST',
            'status' => TicketStatus::WAITING,
        ]);
    }

    public function test_email_notification_driver_sends_mailable(): void
    {
        Mail::fake();

        $driver = $this->app->make(EmailNotificationDriver::class);
        $result = $driver->send($this->ticket, 'usager@example.sn', 'imminent', ['waiting_before' => 1]);

        $this->assertTrue($result);

        Mail::assertSent(TicketNotificationMail::class, function (TicketNotificationMail $mail) {
            return $mail->hasTo('usager@example.sn')
                && $mail->ticket->id === $this->ticket->id
                && $mail->type === 'imminent'
                && str_contains($mail->envelope()->subject, 'imminent');
        });
    }

    public function test_gateway_manager_dispatches_to_email_and_marks_threshold(): void
    {
        Mail::fake();

        // Préférence Email pour le ticket
        $this->prefRepository->savePreference($this->ticket->id, 'email', 'usager@aywa.sn');

        $result = $this->gateway->send($this->ticket, 'approaching', ['waiting_before' => 20]);

        $this->assertTrue($result);

        Mail::assertSent(TicketNotificationMail::class, function (TicketNotificationMail $mail) {
            return $mail->hasTo('usager@aywa.sn')
                && $mail->ticket->id === $this->ticket->id
                && $mail->type === 'approaching';
        });

        // Vérification de l'anti-doublon (notified_approaching passé à true)
        $pref = $this->prefRepository->findByTicketId($this->ticket->id);
        $this->assertNotNull($pref);
        $this->assertTrue($pref->notified_approaching);
        $this->assertFalse($pref->notified_preparing);
    }

    public function test_gateway_manager_skips_when_channel_is_none(): void
    {
        $this->prefRepository->savePreference($this->ticket->id, 'none', null);

        $result = $this->gateway->send($this->ticket, 'called');

        $this->assertFalse($result);
    }

    public function test_preference_repository_save_and_mark_notified(): void
    {
        $pref = $this->prefRepository->savePreference($this->ticket->id, 'email', 'contact@aywa.sn');

        $this->assertEquals(NotificationChannel::EMAIL, $pref->channel);
        $this->assertEquals('contact@aywa.sn', $pref->destination);
        $this->assertFalse($pref->notified_called);

        $this->prefRepository->markNotified($this->ticket->id, 'called');

        $fresh = $this->prefRepository->findByTicketId($this->ticket->id);
        $this->assertTrue($fresh->notified_called);
    }
}
