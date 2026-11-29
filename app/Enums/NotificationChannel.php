<?php

namespace App\Enums;

enum NotificationChannel: string
{
    case EMAIL = 'email';
    case NONE = 'none';

    public function label(): string
    {
        return match ($this) {
            self::EMAIL => 'E-mail',
            self::NONE => 'Aucun (suivi à l\'écran)',
        };
    }
}
