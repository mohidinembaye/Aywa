<?php

namespace App\Enums;

enum NotificationChannel: string
{
    case EMAIL = 'email';
    case SMS = 'sms';
    case WHATSAPP = 'whatsapp';
    case NONE = 'none';

    public function label(): string
    {
        return match ($this) {
            self::EMAIL => 'E-mail',
            self::SMS => 'SMS',
            self::WHATSAPP => 'WhatsApp',
            self::NONE => 'Aucun (suivi à l\'écran)',
        };
    }
}
