<?php

namespace App\Contracts\Services;

use App\Models\Ticket;

/**
 * Contrat pour la génération et la persistance de QR codes de tickets.
 * Garantit l'absence totale de données personnelles (zéro PII).
 */
interface QrCodeServiceInterface
{
    /**
     * Génère une chaîne brute SVG pour un contenu donné.
     */
    public function generateSvg(string $content, int $size = 250): string;

    /**
     * Génère un QR Code SVG pour un ticket (contenant uniquement le tracking_code ou son URL).
     */
    public function generateForTicket(Ticket $ticket, int $size = 250): string;

    /**
     * Génère et stocke le QR Code SVG du ticket via StorageServiceInterface.
     * Retourne le chemin relatif enregistré.
     */
    public function storeTicketQrCode(Ticket $ticket, ?string $disk = null): string;

    /**
     * Retourne l'URL d'accès au QR Code du ticket.
     */
    public function getTicketQrCodeUrl(Ticket $ticket, ?string $disk = null): string;
}
