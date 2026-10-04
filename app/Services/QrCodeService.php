<?php

namespace App\Services;

use App\Contracts\Services\QrCodeServiceInterface;
use App\Contracts\Services\StorageServiceInterface;
use App\Models\Ticket;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Service de génération et de persistance de QR codes de tickets.
 * Utilise BaconQrCode et StorageServiceInterface sans aucun PII.
 */
class QrCodeService implements QrCodeServiceInterface
{
    public function __construct(
        protected StorageServiceInterface $storageService
    ) {}

    public function generateSvg(string $content, int $size = 250): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        return $writer->writeString($content);
    }

    /**
     * Génère le QR Code encodant uniquement le tracking_code (zéro PII).
     */
    public function generateForTicket(Ticket $ticket, int $size = 250): string
    {
        // Encodage strict du tracking_code public (ex: AYWA-C01-XYZ)
        return $this->generateSvg($ticket->tracking_code, $size);
    }

    /**
     * Stocke le QR Code SVG via StorageServiceInterface (disque minio par défaut).
     */
    public function storeTicketQrCode(Ticket $ticket, ?string $disk = null): string
    {
        $path = sprintf('qrcodes/%s.svg', $ticket->tracking_code);

        if (!$this->storageService->exists($path, $disk)) {
            $svg = $this->generateForTicket($ticket);
            $this->storageService->put($path, $svg, $disk);
        }

        return $path;
    }

    /**
     * Retourne l'URL du QR Code du ticket.
     */
    public function getTicketQrCodeUrl(Ticket $ticket, ?string $disk = null): string
    {
        $path = $this->storeTicketQrCode($ticket, $disk);

        return $this->storageService->url($path, $disk);
    }
}
