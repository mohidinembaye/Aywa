<?php

namespace App\Contracts\Repositories;

use App\Models\NotificationPreference;

interface NotificationPreferenceRepositoryInterface
{
    /**
     * Recherche les préférences de notification associées à un ticket.
     */
    public function findByTicketId(string $ticketId): ?NotificationPreference;

    /**
     * Crée ou met à jour les préférences de notification pour un ticket.
     */
    public function savePreference(string $ticketId, string $channel, ?string $destination): NotificationPreference;

    /**
     * Marque un seuil ou statut comme ayant déjà été notifié (anti-doublon / idempotence).
     *
     * @param string $ticketId
     * @param string $thresholdKey 'approaching', 'preparing', 'imminent', 'called'
     */
    public function markNotified(string $ticketId, string $thresholdKey): void;
}
