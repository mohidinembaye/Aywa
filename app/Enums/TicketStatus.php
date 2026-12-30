<?php

namespace App\Enums;

enum TicketStatus: string
{
    case WAITING = 'waiting';
    case CALLED = 'called';
    case SERVING = 'serving';
    case SERVED = 'served';
    case ABSENT = 'absent';
    case CANCELLED = 'cancelled';
    case EXPIRED = 'expired';

    /**
     * Indique si l'état est définitif (terminal).
     * Règle absolue du cahier des charges : on ne revient jamais à waiting depuis un état final.
     */
    public function isFinal(): bool
    {
        return in_array($this, [self::SERVED, self::ABSENT, self::CANCELLED, self::EXPIRED], true);
    }

    /**
     * Vérifie si la transition vers l'état cible est autorisée.
     */
    public function canTransitionTo(self $target): bool
    {
        if ($this->isFinal()) {
            return false;
        }

        return match ($this) {
            self::WAITING => in_array($target, [self::CALLED, self::CANCELLED, self::EXPIRED], true),
            self::CALLED => in_array($target, [self::SERVING, self::ABSENT, self::EXPIRED, self::CANCELLED], true),
            self::SERVING => $target === self::SERVED,
        };
    }

    /**
     * Libellé humain en français pour l'interface.
     */
    public function label(): string
    {
        return match ($this) {
            self::WAITING => 'En attente',
            self::CALLED => 'Appelé',
            self::SERVING => 'En cours de service',
            self::SERVED => 'Servi',
            self::ABSENT => 'Absent',
            self::CANCELLED => 'Annulé',
            self::EXPIRED => 'Expiré',
        };
    }
}
