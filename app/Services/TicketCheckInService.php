<?php

namespace App\Services;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\TicketCheckInServiceInterface;
use App\Data\TicketCheckInResult;
use App\Enums\TicketStatus;
use App\Events\TicketCheckedIn;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service métier unifié pour l'enregistrement de l'arrivée (Check-in).
 * Gère le check-in par tracking code, par ticket ID et par scan de QR code.
 */
class TicketCheckInService implements TicketCheckInServiceInterface
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
    ) {}

    /**
     * Enregistre l'arrivée d'un usager par son code de suivi (ou URL de tracking).
     */
    public function checkInByTrackingCode(string $trackingCode, string $hostUserId): TicketCheckInResult
    {
        $cleanCode = $this->extractTrackingCode($trackingCode);
        $ticket = $this->ticketRepository->findByTrackingCode($cleanCode);

        return $this->processCheckIn($ticket, $hostUserId);
    }

    /**
     * Enregistre l'arrivée d'un usager par l'identifiant UUID de son ticket.
     */
    public function checkInByTicketId(string $ticketId, string $hostUserId): TicketCheckInResult
    {
        $ticket = $this->ticketRepository->findById($ticketId);

        return $this->processCheckIn($ticket, $hostUserId);
    }

    /**
     * Méthode unifiée : accepte indifféremment un tracking code, un UUID ou une URL scannée.
     */
    public function checkIn(string $codeOrUrl, string $hostUserId): TicketCheckInResult
    {
        $cleanCode = $this->extractTrackingCode($codeOrUrl);

        return Str::isUuid($cleanCode)
            ? $this->checkInByTicketId($cleanCode, $hostUserId)
            : $this->checkInByTrackingCode($cleanCode, $hostUserId);
    }

    /**
     * Logique métier centrale du Check-in : idempotence, validation de statut, confirmation de présence.
     */
    protected function processCheckIn(?Ticket $ticket, string $hostUserId): TicketCheckInResult
    {
        if (! $ticket) {
            return new TicketCheckInResult(
                success: false,
                message: 'Ticket introuvable.',
                ticket: null
            );
        }

        // 1. Vérification des statuts finaux (rejet)
        if ($ticket->isFinal()) {
            $statusLabel = method_exists($ticket->status, 'label') ? $ticket->status->label() : (string) $ticket->status->value;

            return new TicketCheckInResult(
                success: false,
                message: sprintf('Ce ticket ne peut pas être validé car il est déjà %s.', strtolower($statusLabel)),
                ticket: $ticket
            );
        }

        // 2. Idempotence : si l'arrivée a déjà été enregistrée
        if ($ticket->checked_in_at !== null) {
            return new TicketCheckInResult(
                success: true,
                message: 'Arrivée déjà enregistrée précédemment.',
                ticket: $ticket,
                presenceConfirmed: $ticket->presence_confirmed_at !== null,
                alreadyCheckedIn: true
            );
        }

        // 3. Enregistrement transactionnel de l'arrivée
        return DB::transaction(function () use ($ticket, $hostUserId) {
            $ticket->checked_in_at = Carbon::now('UTC');
            $ticket->checked_in_by = $hostUserId;

            $presenceConfirmed = false;
            // Si le ticket est déjà appelé au guichet, son arrivée confirme immédiatement sa présence
            if ($ticket->status === TicketStatus::CALLED) {
                $ticket->presence_confirmed_at = Carbon::now('UTC');
                $presenceConfirmed = true;
            }

            $ticket->save();

            // Déclenchement de l'événement I10
            event(new TicketCheckedIn($ticket, $hostUserId, $presenceConfirmed));

            return new TicketCheckInResult(
                success: true,
                message: $presenceConfirmed
                    ? 'Arrivée validée et présence confirmée au guichet.'
                    : 'Arrivée validée avec succès.',
                ticket: $ticket,
                presenceConfirmed: $presenceConfirmed,
                alreadyCheckedIn: false
            );
        });
    }

    /**
     * Extrait le code de suivi nettoyé au cas où une URL complète ait été scannée via le QR Code.
     */
    protected function extractTrackingCode(string $input): string
    {
        $trimmed = trim($input);

        // Si l'entrée est une URL complète (ex: http://.../tickets/AYWA-C01-XYZ)
        if (filter_var($trimmed, FILTER_VALIDATE_URL) || str_contains($trimmed, '/tickets/')) {
            $path = parse_url($trimmed, PHP_URL_PATH) ?? '';
            $segments = explode('/', trim($path, '/'));
            $lastSegment = end($segments);

            if (! empty($lastSegment)) {
                return $lastSegment;
            }
        }

        return $trimmed;
    }
}
