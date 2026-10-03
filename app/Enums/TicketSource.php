<?php

namespace App\Enums;

enum TicketSource: string
{
    case ONLINE = 'online';
    case ONSITE = 'onsite';

    public function label(): string
    {
        return match ($this) {
            self::ONLINE => 'En ligne',
            self::ONSITE => 'Sur place (accueil)',
        };
    }
}
