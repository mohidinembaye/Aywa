<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case AGENT = 'agent';
    case HOST = 'host';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrateur Plateforme',
            self::AGENT => 'Agent Organisation',
            self::HOST => 'Hôte d\'accueil',
        };
    }
}
