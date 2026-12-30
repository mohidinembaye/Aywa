<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Middleware garantissant le cloisonnement strict inter-organisations (Multi-tenant isolation)

namespace App\Http\Middleware;

use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueuePlan;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware EnsureSameOrganization - Cœur de l'isolation multi-tenant dans AYWA.
 *
 * Bloque catégoriquement toute tentative d'un Agent ou d'un Hôte d'accéder
 * à une ressource appartenant à une autre organisation, même en modifiant l'UUID dans l'URL.
 */
class EnsureSameOrganization
{
    /**
     * Intercepte la requête et valide la concordance d'organisation pour chaque paramètre d'URL.
     *
     * @param  Request  $request  La requête HTTP entrante
     * @param  Closure  $next  Le gestionnaire suivant
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Récupération de l'utilisateur authentifié
        $user = $request->user();

        // Si aucun utilisateur n'est authentifié, retour d'une 401
        if (! $user) {
            abort(401, 'Non authentifié. Veuillez vous connecter pour continuer.');
        }

        // 2. Les administrateurs de la plateforme ont une portée globale et ne sont pas restreints à une organisation
        if ($user->isAdmin()) {
            return $next($request);
        }

        // 3. Pour un agent ou un hôte, un identifiant d'organisation est strictement obligatoire
        if (empty($user->organization_id)) {
            abort(403, 'Accès interdit : votre compte n\'est rattaché à aucune organisation valide.');
        }

        // 4. Inspection des paramètres de l'URL pour détecter toute tentative de manipulation d'UUID
        $route = $request->route();
        $params = $route ? $route->parameters() : [];

        foreach ($params as $key => $value) {
            // Vérification pour un paramètre d'organisation explicite
            if (in_array($key, ['organization', 'organization_id', 'organizationId'], true)) {
                $orgId = $value instanceof Organization ? $value->id : (string) $value;
                if ($orgId !== (string) $user->organization_id) {
                    abort(403, 'Accès interdit : vous ne pouvez pas accéder aux données d\'une autre organisation.');
                }
            }

            // Vérification pour un établissement
            if (in_array($key, ['establishment', 'establishment_id', 'establishmentId'], true)) {
                $establishment = $value instanceof Establishment ? $value : Establishment::find($value);
                if ($establishment && (string) $establishment->organization_id !== (string) $user->organization_id) {
                    abort(403, 'Accès interdit : cet établissement appartient à une autre organisation.');
                }

                // Pour un hôte, restriction supplémentaire : il ne peut accéder qu'à son propre établissement
                if ($establishment && $user->isHost() && (string) $establishment->id !== (string) $user->establishment_id) {
                    abort(403, 'Accès interdit : un hôte ne peut accéder qu\'à son propre établissement assigné.');
                }
            }

            // Vérification pour un service
            if (in_array($key, ['service', 'service_id', 'serviceId'], true)) {
                $service = $value instanceof Service ? $value : Service::with('establishment')->find($value);
                if ($service && $service->establishment) {
                    if ((string) $service->establishment->organization_id !== (string) $user->organization_id) {
                        abort(403, 'Accès interdit : ce service appartient à une autre organisation.');
                    }

                    if ($user->isHost() && (string) $service->establishment_id !== (string) $user->establishment_id) {
                        abort(403, 'Accès interdit : ce service ne fait pas partie de votre établissement.');
                    }
                }
            }

            // Vérification pour une file d'attente
            if (in_array($key, ['queue', 'queue_id', 'queueId'], true)) {
                $queue = $value instanceof Queue ? $value : Queue::with('service.establishment')->find($value);
                if ($queue && $queue->service && $queue->service->establishment) {
                    if ((string) $queue->service->establishment->organization_id !== (string) $user->organization_id) {
                        abort(403, 'Accès interdit : cette file d\'attente appartient à une autre organisation.');
                    }

                    if ($user->isHost() && (string) $queue->service->establishment_id !== (string) $user->establishment_id) {
                        abort(403, 'Accès interdit : cette file d\'attente ne fait pas partie de votre établissement.');
                    }
                }
            }

            // Vérification pour un ticket
            if (in_array($key, ['ticket', 'ticket_id', 'ticketId'], true)) {
                $ticket = $value instanceof Ticket ? $value : Ticket::with('queue.service.establishment')->find($value);
                if ($ticket && $ticket->queue && $ticket->queue->service && $ticket->queue->service->establishment) {
                    if ((string) $ticket->queue->service->establishment->organization_id !== (string) $user->organization_id) {
                        abort(403, 'Accès interdit : ce ticket appartient à une autre organisation.');
                    }

                    if ($user->isHost() && (string) $ticket->queue->service->establishment_id !== (string) $user->establishment_id) {
                        abort(403, 'Accès interdit : ce ticket ne concerne pas votre établissement.');
                    }
                }
            }

            // Vérification pour un plan journalier de file
            if ($key === 'plan' || $key === 'queue_plan') {
                $plan = $value instanceof QueuePlan ? $value : QueuePlan::with('service.establishment')->find($value);
                if ($plan && $plan->service && $plan->service->establishment) {
                    if ((string) $plan->service->establishment->organization_id !== (string) $user->organization_id) {
                        abort(403, 'Accès interdit : cette planification appartient à une autre organisation.');
                    }
                }
            }

            // Vérification pour un compte utilisateur cible (hôte ou autre agent)
            if (in_array($key, ['host', 'agent', 'user'], true)) {
                $targetUser = $value instanceof User ? $value : User::find($value);
                if ($targetUser && (string) $targetUser->organization_id !== (string) $user->organization_id) {
                    abort(403, 'Accès interdit : cet utilisateur n\'appartient pas à votre organisation.');
                }
            }
        }

        // 5. Vérification des données soumises dans le corps (camelCase ou snake_case).
        foreach ([
            'organization_id', 'organizationId',
            'establishment_id', 'establishmentId',
            'service_id', 'serviceId',
            'queue_id', 'queueId',
            'ticket_id', 'ticketId',
        ] as $key) {
            if (! $request->has($key) || ! $request->input($key)) {
                continue;
            }

            $value = $request->input($key);
            if (str_starts_with($key, 'organization')) {
                if ((string) $value !== (string) $user->organization_id) {
                    abort(403, 'Accès interdit : vous ne pouvez pas créer de données rattachées à une autre organisation.');
                }
            } elseif (str_starts_with($key, 'establishment')) {
                $establishment = Establishment::find($value);
                if ($establishment && (string) $establishment->organization_id !== (string) $user->organization_id) {
                    abort(403, 'Accès interdit : tentative d\'assignation d\'un établissement hors organisation.');
                }
                if ($establishment && $user->isHost() && ! empty($user->establishment_id) && (string) $establishment->id !== (string) $user->establishment_id) {
                    abort(403, 'Accès interdit : un hôte ne peut accéder qu\'à son propre établissement assigné.');
                }
            } elseif (str_starts_with($key, 'service')) {
                $service = Service::with('establishment')->find($value);
                if ($service && $service->establishment) {
                    if ((string) $service->establishment->organization_id !== (string) $user->organization_id) {
                        abort(403, 'Accès interdit : ce service appartient à une autre organisation.');
                    }
                    if ($user->isHost() && ! empty($user->establishment_id) && (string) $service->establishment_id !== (string) $user->establishment_id) {
                        abort(403, 'Accès interdit : ce service ne fait pas partie de votre établissement.');
                    }
                }
            } elseif (str_starts_with($key, 'queue')) {
                $queue = Queue::with('service.establishment')->find($value);
                if ($queue && $queue->service && $queue->service->establishment) {
                    if ((string) $queue->service->establishment->organization_id !== (string) $user->organization_id) {
                        abort(403, 'Accès interdit : cette file d\'attente appartient à une autre organisation.');
                    }
                    if ($user->isHost() && ! empty($user->establishment_id) && (string) $queue->service->establishment_id !== (string) $user->establishment_id) {
                        abort(403, 'Accès interdit : cette file d\'attente ne fait pas partie de votre établissement.');
                    }
                }
            } elseif (str_starts_with($key, 'ticket')) {
                $ticket = Ticket::with('queue.service.establishment')->find($value);
                if ($ticket && $ticket->queue && $ticket->queue->service && $ticket->queue->service->establishment) {
                    if ((string) $ticket->queue->service->establishment->organization_id !== (string) $user->organization_id) {
                        abort(403, 'Accès interdit : ce ticket appartient à une autre organisation.');
                    }
                    if ($user->isHost() && ! empty($user->establishment_id) && (string) $ticket->queue->service->establishment_id !== (string) $user->establishment_id) {
                        abort(403, 'Accès interdit : ce ticket ne concerne pas votre établissement.');
                    }
                }
            }
        }

        // 6. Toutes les vérifications de cloisonnement ont réussi
        return $next($request);
    }
}
