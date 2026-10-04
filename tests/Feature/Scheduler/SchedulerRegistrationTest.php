<?php

namespace Tests\Feature\Scheduler;

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Tests\TestCase;

class SchedulerRegistrationTest extends TestCase
{
    public function test_all_aywa_scheduled_tasks_are_properly_registered(): void
    {
        /** @var Schedule $schedule */
        $schedule = app(Schedule::class);

        $events = collect($schedule->events());

        // 1. aywa:open-daily-queues à 00:00
        $openQueuesEvent = $events->first(function (Event $event) {
            return str_contains($event->command, 'aywa:open-daily-queues');
        });
        $this->assertNotNull($openQueuesEvent, "aywa:open-daily-queues n'est pas enregistré dans le scheduler.");
        $this->assertEquals('0 0 * * *', $openQueuesEvent->expression);
        $this->assertTrue($openQueuesEvent->withoutOverlapping);

        // 2. aywa:expire-tickets chaque minute
        $expireTicketsEvent = $events->first(function (Event $event) {
            return str_contains($event->command, 'aywa:expire-tickets');
        });
        $this->assertNotNull($expireTicketsEvent, "aywa:expire-tickets n'est pas enregistré dans le scheduler.");
        $this->assertEquals('* * * * *', $expireTicketsEvent->expression);
        $this->assertTrue($expireTicketsEvent->withoutOverlapping);

        // 3. aywa:daily-report à 23:30
        $dailyReportEvent = $events->first(function (Event $event) {
            return str_contains($event->command, 'aywa:daily-report');
        });
        $this->assertNotNull($dailyReportEvent, "aywa:daily-report n'est pas enregistré dans le scheduler.");
        $this->assertEquals('30 23 * * *', $dailyReportEvent->expression);
        $this->assertTrue($dailyReportEvent->withoutOverlapping);

        // 4. aywa:close-queues à 23:59
        $closeQueuesEvent = $events->first(function (Event $event) {
            return str_contains($event->command, 'aywa:close-queues');
        });
        $this->assertNotNull($closeQueuesEvent, "aywa:close-queues n'est pas enregistré dans le scheduler.");
        $this->assertEquals('59 23 * * *', $closeQueuesEvent->expression);
        $this->assertTrue($closeQueuesEvent->withoutOverlapping);
    }
}
