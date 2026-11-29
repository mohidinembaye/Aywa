<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\QrCodeServiceInterface;
use App\Contracts\Services\TicketCheckInServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CheckInTicketRequest;
use App\Services\TicketCheckInService;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;

/**
 * Contrôleur mince pour le Check-in (scan QR et saisie manuelle) et la diffusion du QR code.
 */
class TicketCheckInController extends Controller
{
    /**
     * Enregistre l'arrivée d'un usager en déléguant exclusivement à TicketCheckInServiceInterface.
     */
    public function checkIn(
        CheckInTicketRequest $request,
        TicketCheckInServiceInterface $checkInService
    ): JsonResponse {
        $code = $request->validated('code');
        $hostUserId = auth()->id() ?? $request->validated('host_user_id');

        $result = $checkInService instanceof TicketCheckInService
            ? $checkInService->checkIn($code, (string) $hostUserId)
            : $checkInService->checkInByTrackingCode($code, (string) $hostUserId);

        if (! $result->success) {
            $status = $result->ticket ? 422 : 404;

            return response()->json([
                'status' => 'error',
                'message' => $result->message,
            ], $status);
        }

        return response()->json([
            'status' => 'success',
            'message' => $result->message,
            'data' => [
                'ticket_id' => $result->ticket?->id,
                'ticket_number' => $result->ticket?->number,
                'tracking_code' => $result->ticket?->tracking_code,
                'status' => $result->ticket?->status instanceof \BackedEnum ? $result->ticket?->status->value : (string) $result->ticket?->status,
                'checked_in_at' => $result->ticket?->checked_in_at?->toIso8601String(),
                'presence_confirmed' => $result->presenceConfirmed,
                'already_checked_in' => $result->alreadyCheckedIn,
            ],
        ], 200);
    }

    /**
     * Retourne l'URL du QR Code du ticket en déléguant strictement à QrCodeServiceInterface.
     */
    public function qrCode(
        string $identifier,
        TicketService $ticketService,
        QrCodeServiceInterface $qrCodeService
    ): JsonResponse {
        $ticket = $ticketService->findTicket($identifier);

        if (! $ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        $url = $qrCodeService->getTicketQrCodeUrl($ticket);
        $path = sprintf('qrcodes/%s.svg', $ticket->tracking_code);

        return response()->json([
            'status' => 'success',
            'data' => [
                'ticket_number' => $ticket->number,
                'tracking_code' => $ticket->tracking_code,
                'qr_code_path' => $path,
                'qr_code_url' => $url,
            ],
        ], 200);
    }
}
