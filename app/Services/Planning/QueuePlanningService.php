<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Service métier pour la planification hebdomadaire et la gestion des files journalières

namespace App\Services\Planning;

use App\Models\Queue;
use App\Models\QueuePlan;
use App\Models\QueueSetting;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

/**
 * QueuePlanningService - Pilote les plans d'ouverture et les files journalières d'une organisation.
 */
class QueuePlanningService
{
    /**
     * Récupère tous les plans d'ouverture hebdomadaires des services de l'organisation.
     */
    public function getPlansForOrganization(string $organizationId): Collection
    {
        return QueuePlan::whereHas('service.establishment', function ($q) use ($organizationId) {
            $q->where('organization_id', $organizationId);
        })
            ->with(['service.establishment'])
            ->orderBy('day_of_week')
            ->orderBy('opens_at')
            ->get();
    }

    /**
     * Crée un nouveau plan d'ouverture pour un service.
     */
    public function createPlan(array $data): QueuePlan
    {
        return QueuePlan::create([
            'service_id' => $data['service_id'],
            'day_of_week' => (int) $data['day_of_week'],
            'opens_at' => $data['opens_at'],
            'closes_at' => $data['closes_at'],
            'is_active' => true,
        ]);
    }

    /**
     * Met à jour un plan hebdomadaire.
     */
    public function updatePlan(QueuePlan $plan, array $data): QueuePlan
    {
        $plan->update([
            'day_of_week' => isset($data['day_of_week']) ? (int) $data['day_of_week'] : $plan->day_of_week,
            'opens_at' => $data['opens_at'] ?? $plan->opens_at,
            'closes_at' => $data['closes_at'] ?? $plan->closes_at,
            'is_active' => isset($data['is_active']) ? (bool) $data['is_active'] : $plan->is_active,
        ]);

        return $plan;
    }

    /**
     * Supprime un plan hebdomadaire.
     */
    public function deletePlan(QueuePlan $plan): bool
    {
        return $plan->delete();
    }

    /**
     * Récupère les files d'attente ouvertes pour la date du jour au sein de l'organisation.
     */
    public function getTodayQueuesForOrganization(string $organizationId): Collection
    {
        $today = Carbon::today('UTC')->toDateString();

        return Queue::where('date', $today)
            ->whereHas('service.establishment', function ($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            })
            ->with(['service.establishment', 'settings', 'tickets'])
            ->get();
    }

    /**
     * Récupère les files du jour pour un établissement spécifique (vue Hôte).
     */
    public function getTodayQueuesForEstablishment(string $establishmentId): Collection
    {
        $today = Carbon::today('UTC')->toDateString();

        return Queue::where('date', $today)
            ->whereHas('service', function ($q) use ($establishmentId) {
                $q->where('establishment_id', $establishmentId);
            })
            ->with(['service', 'settings', 'tickets'])
            ->get();
    }

    /**
     * Crée ou met à jour la file d'attente d'un service pour le jour même.
     */
    public function createOrUpdateDailyQueue(array $data): Queue
    {
        $date = $data['date'] ?? Carbon::today('UTC')->toDateString();
        $status = $data['status'] ?? 'open';

        // Recherche ou création avec contrainte d'unicité (service_id + date)
        $queue = Queue::firstOrCreate(
            [
                'service_id' => $data['service_id'],
                'date' => $date,
            ],
            [
                'status' => $status,
                'opened_at' => $status === 'open' ? Carbon::now('UTC') : null,
            ]
        );

        if (! $queue->wasRecentlyCreated) {
            $queue->update([
                'status' => $status,
            ]);
        }

        // Création des paramètres par défaut s'ils n'existent pas
        if (! $queue->settings) {
            QueueSetting::create([
                'queue_id' => $queue->id,
                'presence_grace_period_seconds' => 300,
                'alert_threshold_approaching' => 15,
                'alert_threshold_preparing' => 5,
                'alert_threshold_imminent' => 1,
            ]);
        }

        return $queue;
    }

    /**
     * Modifie l'état opérationnel d'une file d'attente (open, paused, closed).
     */
    public function updateQueueStatus(Queue $queue, string $status): Queue
    {
        $update = ['status' => $status];

        if ($status === 'closed' && empty($queue->closed_at)) {
            $update['closed_at'] = Carbon::now('UTC');
        } elseif ($status === 'open' && empty($queue->opened_at)) {
            $update['opened_at'] = Carbon::now('UTC');
        }

        $queue->update($update);

        return $queue;
    }
}
