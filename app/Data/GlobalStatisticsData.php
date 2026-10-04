<?php

namespace App\Data;

/**
 * GlobalStatisticsData - DTO représentant les statistiques agrégées pour le dashboard Admin.
 *
 * Immuable et typé, ce DTO encapsule les métriques globales et les séries
 * nécessaires au rendu graphique côté navigateur sans exposer de modèle Eloquent
 * ni de données personnelles.
 */
readonly class GlobalStatisticsData
{
    /**
     * @param  string  $period  Identifiant de période sélectionnée ('today', '7d', '30d', etc.)
     * @param  string  $startDate  Date de début (Y-m-d)
     * @param  string  $endDate  Date de fin (Y-m-d)
     * @param  int  $ticketsCount  Total des tickets émis sur la période
     * @param  int  $servedCount  Total des tickets servis
     * @param  int  $absentCount  Total des tickets déclarés absents
     * @param  int  $cancelledCount  Total des tickets annulés
     * @param  int  $waitingCount  Total des tickets en attente
     * @param  float  $averageWaitTimeMinutes  Temps d'attente moyen en minutes
     * @param  array<int, array{date: string, label: string, tickets: int, served: int, absent: int}>  $dailyTrend
     * @param  array<int, array{hour: string, label: string, count: int}>  $hourlyTraffic
     * @param  array<int, array{name: string, slug: string, tickets: int, served: int, service_rate: float}>  $organizationActivity
     * @param  array<string, mixed>  $chartData  Données structurées pour les graphiques côté navigateur
     */
    public function __construct(
        public string $period,
        public string $startDate,
        public string $endDate,
        public int $ticketsCount,
        public int $servedCount,
        public int $absentCount,
        public int $cancelledCount,
        public int $waitingCount,
        public float $averageWaitTimeMinutes,
        public array $dailyTrend,
        public array $hourlyTraffic,
        public array $organizationActivity,
        public array $chartData = [],
    ) {}

    /**
     * Calcule le taux global de service (% de tickets servis sur le total).
     */
    public function serviceRate(): float
    {
        if ($this->ticketsCount === 0) {
            return 0.0;
        }

        return round(($this->servedCount / $this->ticketsCount) * 100, 1);
    }

    /**
     * Calcule le taux d'abandon / absence (% de tickets absents sur le total).
     */
    public function absenceRate(): float
    {
        if ($this->ticketsCount === 0) {
            return 0.0;
        }

        return round(($this->absentCount / $this->ticketsCount) * 100, 1);
    }
}
