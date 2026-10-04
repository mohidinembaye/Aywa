<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Services\Access\AdminManagementService;
use App\Services\AdminStatisticsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * AdminDashboardController - Contrôleur central de l'espace d'administration AYWA.
 *
 * Gère les sections principales de l'administration :
 * 1. Vue globale (Dashboard statistiques, graphiques et métriques d'organisations)
 * 2. Activité (Flux chronologique assaini des événements récents)
 * 3. Audit (Recherche et consultation paginée des traces d'audit)
 * 4. Paramètres (Configuration sécurité et qualité)
 *
 * Sécurité : Chaque action applique un contrôle strict via la Gate 'manage-platform'.
 */
class AdminDashboardController extends Controller
{
    public function __construct(
        protected ?AdminManagementService $adminService = null
    ) {}

    /**
     * Vue globale : statistiques d'activité et données de graphiques.
     */
    public function index(Request $request, AdminStatisticsService $statisticsService): View
    {
        $this->ensureAdminAccess();

        $period = (string) $request->query('period', '7d');
        $stats = $statisticsService->getDashboardStatistics($period);
        $metrics = $this->adminService ? $this->adminService->getGlobalMetrics() : [];

        return view('admin.index', [
            'stats' => $stats,
            'activePeriod' => $stats->period,
            'metrics' => $metrics,
            'user' => $request->user(),
        ]);
    }

    /**
     * Page Activité : flux d'activité récent basé sur audit_logs.
     */
    public function activity(Request $request): View
    {
        $this->ensureAdminAccess();

        $actionFilter = $request->query('action');

        $query = AuditLog::with(['user', 'organization'])
            ->latest('id');

        if (is_string($actionFilter) && $actionFilter !== '') {
            $query->where('action', $actionFilter);
        }

        $rawActivities = $query->limit(50)->get();

        // Assainissement strict : suppression de toute clé ou valeur sensible
        $activities = $rawActivities->map(function (AuditLog $log) {
            $log->old_values = $this->sanitizeValues($log->old_values);
            $log->new_values = $this->sanitizeValues($log->new_values);

            return $log;
        });

        return view('admin.activity', [
            'activities' => $activities,
            'selectedAction' => is_string($actionFilter) ? $actionFilter : '',
        ]);
    }

    /**
     * Page Audit : journal d'audit complet paginé et filtrable.
     */
    public function audit(Request $request): View
    {
        $this->ensureAdminAccess();

        $query = AuditLog::with(['user', 'organization'])
            ->latest('id');

        if ($request->filled('action')) {
            $query->where('action', (string) $request->query('action'));
        }

        if ($request->filled('organization_id')) {
            $query->where('organization_id', (string) $request->query('organization_id'));
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', (string) $request->query('date'));
        }

        $logs = $query->paginate(20)->withQueryString();

        // Assainissement des données affichées
        $logs->getCollection()->transform(function (AuditLog $log) {
            $log->old_values = $this->sanitizeValues($log->old_values);
            $log->new_values = $this->sanitizeValues($log->new_values);

            return $log;
        });

        $organizations = Organization::orderBy('name')->get(['id', 'name']);

        return view('admin.audit', [
            'logs' => $logs,
            'organizations' => $organizations,
            'filters' => [
                'action' => (string) $request->query('action', ''),
                'organization_id' => (string) $request->query('organization_id', ''),
                'date' => (string) $request->query('date', ''),
            ],
        ]);
    }

    /**
     * Page Paramètres : synthèse de la gouvernance de sécurité et qualité I11.
     */
    public function settings(): View
    {
        $this->ensureAdminAccess();

        $settings = [
            'security_headers' => [
                'X-Content-Type-Options' => 'nosniff',
                'X-Frame-Options' => 'DENY',
                'X-XSS-Protection' => '1; mode=block',
                'Referrer-Policy' => 'strict-origin-when-cross-origin',
                'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains',
            ],
            'request_id' => [
                'statut' => 'Actif',
                'en_tete' => 'X-Request-ID',
                'format' => 'UUID v4 automatique ou propagation',
            ],
            'throttling' => [
                'limite' => '5 créations / minute / adresse IP',
                'statut_http' => '429 Too Many Requests',
                'en_tete_attente' => 'Retry-After: 60',
            ],
            'protection_http' => [
                'csrf_web' => 'Actif (protection formulaires et requêtes Web)',
                'cors_api' => 'Configuré (séparation stricte /api/* et en-têtes autorisés)',
            ],
            'audit' => [
                'evenements_ecoutes' => [
                    'TicketCreated' => 'Création d\'un ticket',
                    'TicketCalled' => 'Appel au guichet',
                    'TicketServing' => 'Prise en charge au guichet',
                    'TicketServed' => 'Clôture du service',
                    'TicketAbsent' => 'Non présentation de l\'usager',
                    'TicketCancelled' => 'Annulation du ticket',
                    'TicketCheckedIn' => 'Scan QR / Présence confirmée',
                ],
                'stockage' => 'Table audit_logs (immuable, traçabilité horodatée)',
            ],
        ];

        return view('admin.settings', [
            'settings' => $settings,
        ]);
    }

    /**
     * Vérifie les droits de l'utilisateur pour l'accès aux pages Admin.
     * Refuse immédiatement avec une erreur HTTP 403 propre si non autorisé ou anonyme.
     */
    protected function ensureAdminAccess(): void
    {
        if (! auth()->check() || ! Gate::allows('manage-platform')) {
            abort(403, 'Accès réservé aux administrateurs de la plateforme AYWA.');
        }
    }

    /**
     * Supprime de façon récursive les clés ou données sensibles d'un tableau d'audit.
     *
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    protected function sanitizeValues(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        $sensitiveKeys = ['password', 'token', 'secret', 'key', 'auth', 'remember_token', 'credential'];
        $clean = [];

        foreach ($values as $k => $v) {
            $lowerKey = strtolower((string) $k);
            foreach ($sensitiveKeys as $sensitive) {
                if (str_contains($lowerKey, $sensitive)) {
                    continue 2;
                }
            }

            if (is_array($v)) {
                $clean[$k] = $this->sanitizeValues($v);
            } else {
                $clean[$k] = $v;
            }
        }

        return $clean;
    }
}
