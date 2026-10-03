<?php

namespace App\Contracts\Services;

use App\Data\TicketCheckInResult;

interface TicketCheckInServiceInterface
{
    /**
     * Enregistre l'arrivée d'un usager en scannant son QR code ou en saisissant son code de suivi.
     * Si le ticket est déjà appelé, confirme immédiatement sa présence.
     * Cette méthode est idempotente : un deuxième scan ne produit aucun effet en plus.
     */
    public function checkInByTrackingCode(string $trackingCode, string $hostUserId): TicketCheckInResult;

    public function checkInByTicketId(string $ticketId, string $hostUserId): TicketCheckInResult;
}
