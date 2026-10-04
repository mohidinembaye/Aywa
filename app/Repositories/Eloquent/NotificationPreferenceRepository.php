<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Enums\NotificationChannel;
use App\Models\NotificationPreference;

class NotificationPreferenceRepository implements NotificationPreferenceRepositoryInterface
{
    public function findByTicketId(string $ticketId): ?NotificationPreference
    {
        return NotificationPreference::where('ticket_id', $ticketId)->first();
    }

    public function savePreference(string $ticketId, string $channel, ?string $destination): NotificationPreference
    {
        $channelEnum = NotificationChannel::tryFrom($channel) ?? NotificationChannel::NONE;

        return NotificationPreference::updateOrCreate(
            ['ticket_id' => $ticketId],
            [
                'channel' => $channelEnum,
                'destination' => $destination,
            ]
        );
    }

    public function markNotified(string $ticketId, string $thresholdKey): void
    {
        $column = match ($thresholdKey) {
            'approaching' => 'notified_approaching',
            'preparing' => 'notified_preparing',
            'imminent' => 'notified_imminent',
            'called' => 'notified_called',
            default => null,
        };

        if ($column) {
            NotificationPreference::where('ticket_id', $ticketId)->update([
                $column => true,
            ]);
        }
    }
}
