<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur protégeant les actions sensibles sur les tickets et validant le refus 403 pour l'hôte

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\Lifecycle\CheckIn\TicketCheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * HostTicketActionController - Vérifie l'application stricte des interdictions pesant sur l'Hôte.
 *
 * RÈGLE DE SÉCURITÉ FORMELLE (Condition de passage I4) :
 * L'Hôte ne peut ni appeler, ni commencer, ni terminer, ni marquer absent (retourne 403).
 * L'Hôte a le droit de valider la présence (check-in / pointage) de son établissement.
 */
class HostTicketActionController extends Controller
{
    /**
     * Tentative d'appel du ticket suivant.
     * Toujours refusée pour un hôte (403 Forbidden).
     */
    public function callNext(Request $request, Ticket $ticket): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        // Contrôle via TicketPolicy::callNext
        if ($user->cannot('callNext', $ticket)) {
            abort(403, 'Accès interdit : un compte hôte ne peut pas appeler de ticket.');
        }

        return back()->with('success', 'Ticket appelé.');
    }

    /**
     * Tentative de démarrage de prise en charge d'un ticket.
     * Toujours refusée pour un hôte (403 Forbidden).
     */
    public function startServing(Request $request, Ticket $ticket): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if ($user->cannot('startServing', $ticket)) {
            abort(403, 'Accès interdit : un compte hôte ne peut pas commencer la prise en charge d\'un ticket.');
        }

        return back()->with('success', 'Prise en charge démarrée.');
    }

    /**
     * Tentative de finalisation d'un ticket.
     * Toujours refusée pour un hôte (403 Forbidden).
     */
    public function completeServing(Request $request, Ticket $ticket): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if ($user->cannot('completeServing', $ticket)) {
            abort(403, 'Accès interdit : un compte hôte ne peut pas terminer un ticket.');
        }

        return back()->with('success', 'Ticket marqué comme terminé.');
    }

    /**
     * Tentative de marquer un usager absent.
     * Toujours refusée pour un hôte (403 Forbidden).
     */
    public function markAbsent(Request $request, Ticket $ticket): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if ($user->cannot('markAbsent', $ticket)) {
            abort(403, 'Accès interdit : un compte hôte ne peut pas marquer un usager comme absent.');
        }

        return back()->with('success', 'Ticket marqué comme absent.');
    }

    /**
     * Validation de la présence de l'usager à l'accueil (Check-in).
     * Action autorisée pour l'hôte de l'établissement concerné.
     */
    public function checkIn(Request $request, Ticket $ticket): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        // Contrôle via TicketPolicy::checkIn
        if ($user->cannot('checkIn', $ticket)) {
            abort(403, 'Accès interdit : vous ne pouvez valider que les tickets de votre établissement.');
        }

        // Délégation au service de check-in (vérifie état final, enregistre checked_in_by et émet TicketCheckedIn)
        $result = app(TicketCheckInService::class)->checkIn(
            (string) $ticket->tracking_code,
            $user
        );
        $ticket = $result->ticket ?? $ticket->fresh();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Présence validée avec succès pour le ticket '.$ticket->number,
                'ticket' => $ticket,
            ], 200);
        }

        return back()->with('success', 'Présence validée pour le ticket '.$ticket->number);
    }
}
