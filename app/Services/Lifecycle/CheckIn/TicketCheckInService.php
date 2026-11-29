<?php

namespace App\Services\Lifecycle\CheckIn;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\TicketCheckInServiceInterface;
use App\Data\TicketCheckInResult;
use App\Data\TicketScanResultData;
use App\Events\TicketScanned;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class TicketCheckInService implements TicketCheckInServiceInterface
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository
    ) {}

    /**
     * Enregistre l'arrivée physique de l'usager par scan de son QR code ou saisie de son code de suivi.
     * ZÉRO requête query dans le service : délégation exclusive au Repository.
     *
     * @param  string  $tokenOrCode  Jeton QR code ou code de suivi unique
     * @param  User|null  $operator  Hôte ou agent effectuant le check-in
     *
     * @throws HttpException 403 si le ticket n'appartient pas à l'organisation de l'opérateur
     */
    public function checkIn(string $tokenOrCode, ?User $operator = null): TicketScanResultData
    {
        // 1. Recherche du ticket par QR token ou code de suivi via le Repository (0 query)
        $ticket = $this->ticketRepository->findByQrCodeToken($tokenOrCode);

        if (! $ticket) {
            $ticket = $this->ticketRepository->findByTrackingCode($tokenOrCode);
        }

        if (! $ticket) {
            return new TicketScanResultData(
                success: false,
                ticket: null,
                message: 'Ticket introuvable pour le code ou jeton fourni.'
            );
        }

        // 2. Vérification d'isolation multi-organisations (règle 6 & contraintes I7)
        if ($operator && ! empty($operator->organization_id)) {
            $ticketOrgId = $this->getTicketOrganizationId($ticket);

            if ($ticketOrgId && $operator->organization_id !== $ticketOrgId) {
                throw new HttpException(403, "Ce ticket n'appartient pas à votre organisation.");
            }
        }

        $currentStatus = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;

        // 3. Vérification des états rejetés (annulé, absent, expiré, servi)
        if (in_array($currentStatus, ['cancelled', 'absent', 'expired', 'served'], true)) {
            return new TicketScanResultData(
                success: false,
                ticket: $ticket,
                message: sprintf(
                    "Ce ticket ne peut pas être validé car il est déjà '%s'.",
                    $currentStatus
                )
            );
        }

        // 4. Idempotence : un second scan est sans effet
        if ($ticket->checked_in_at !== null) {
            return new TicketScanResultData(
                success: true,
                ticket: $ticket,
                message: 'Arrivée déjà enregistrée précédemment.',
                alreadyCheckedIn: true
            );
        }

        // 5. Enregistrement de l'arrivée et confirmation de présence si appelé
        return DB::transaction(function () use ($ticket, $operator, $currentStatus) {
            $ticket->checked_in_at = now();
            if ($operator) {
                $ticket->checked_in_by = (string) $operator->id;
            }

            $presenceConfirmed = false;
            // Si le ticket a déjà été appelé au guichet, son arrivée confirme immédiatement sa présence
            if ($currentStatus === 'called') {
                $ticket->presence_confirmed_at = now();
                $presenceConfirmed = true;
            }

            $ticket->save();

            $operatorId = $operator?->id ? (string) $operator->id : null;

            // Déclenchement de l'événement applicatif après commit
            DB::afterCommit(function () use ($ticket, $operatorId) {
                event(new TicketScanned($ticket, $operatorId));
            });

            return new TicketScanResultData(
                success: true,
                ticket: $ticket,
                message: 'Arrivée validée avec succès. Présence confirmée sur site.',
                alreadyCheckedIn: false,
                presenceConfirmed: $presenceConfirmed
            );
        });
    }

    /**
     * Implémentation du contrat TicketCheckInServiceInterface.
     */
    public function checkInByTrackingCode(string $trackingCode, string $hostUserId): TicketCheckInResult
    {
        $operator = User::find($hostUserId);
        $result = $this->checkIn($trackingCode, $operator);

        return new TicketCheckInResult(
            success: $result->success,
            message: $result->message,
            ticket: $result->ticket,
            presenceConfirmed: $result->presenceConfirmed,
            alreadyCheckedIn: $result->alreadyCheckedIn
        );
    }

    public function checkInByTicketId(string $ticketId, string $hostUserId): TicketCheckInResult
    {
        $ticket = $this->ticketRepository->findById($ticketId);
        if (! $ticket) {
            return new TicketCheckInResult(
                success: false,
                message: 'Ticket introuvable.'
            );
        }

        $operator = User::find($hostUserId);
        $result = $this->checkIn($ticket->tracking_code, $operator);

        return new TicketCheckInResult(
            success: $result->success,
            message: $result->message,
            ticket: $result->ticket,
            presenceConfirmed: $result->presenceConfirmed,
            alreadyCheckedIn: $result->alreadyCheckedIn
        );
    }

    /**
     * Résout l'identifiant d'organisation rattaché à un ticket.
     */
    protected function getTicketOrganizationId(Ticket $ticket): ?string
    {
        return $ticket->queue?->service?->establishment?->organization_id;
    }
}
