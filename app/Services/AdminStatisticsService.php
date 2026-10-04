<?php

namespace App\Services;

use App\Data\GlobalStatisticsData;
use App\Reports\Contracts\ReportProviderInterface;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * AdminStatisticsService - Service métier de préparation des statistiques Admin.
 *
 * Responsabilité unique :
 * 1. Résoudre la fenêtre temporelle selon la période demandée.
 * 2. Consommer le contrat de rapport I9 (ReportProviderInterface).
 * 3. Structurer et formater les agrégats et les séries de graphiques.
 * 4. Retourner un DTO immuable GlobalStatisticsData.
 *
 * RÈGLE ABSOLUE :
 * - Aucun objet Request Laravel n'entre dans ce service.
 * - Aucun rendu HTML ou dessin de graphique n'est effectué ici.
 */
class AdminStatisticsService
{
    public function __construct(
        protected ReportProviderInterface $reportProvider
    ) {}

    /**
     * Récupère et prépare les statistiques globales pour le dashboard Admin.
     *
     * @param  string  $period  Période souhaitée ('today', '7d', '30d')
     */
    public function getDashboardStatistics(string $period = '7d'): GlobalStatisticsData
    {
        $normalizedPeriod = $this->normalizePeriod($period);
        [$startDate, $endDate] = $this->resolveDateRange($normalizedPeriod);

        $raw = $this->reportProvider->getAggregatedStatistics($normalizedPeriod, $startDate, $endDate);

        $chartData = $this->buildChartData($raw);

        return new GlobalStatisticsData(
            period: $normalizedPeriod,
            startDate: $startDate->format('Y-m-d'),
            endDate: $endDate->format('Y-m-d'),
            ticketsCount: $raw['tickets_count'],
            servedCount: $raw['served_count'],
            absentCount: $raw['absent_count'],
            cancelledCount: $raw['cancelled_count'],
            waitingCount: $raw['waiting_count'],
            averageWaitTimeMinutes: $raw['average_wait_time_minutes'],
            dailyTrend: $raw['daily_trend'],
            hourlyTraffic: $raw['hourly_traffic'],
            organizationActivity: $raw['organization_activity'],
            chartData: $chartData,
        );
    }

    /**
     * Normalise l'identifiant de période pour sécuriser les requêtes.
     */
    protected function normalizePeriod(string $period): string
    {
        return match ($period) {
            'today', '1d' => 'today',
            '30d', 'month' => '30d',
            default => '7d',
        };
    }

    /**
     * Calcule les bornes de dates [startDate, endDate] en fonction de la période.
     *
     * @return array{0: CarbonInterface, 1: CarbonInterface}
     */
    protected function resolveDateRange(string $period): array
    {
        $now = Carbon::now();

        return match ($period) {
            'today' => [
                $now->copy()->startOfDay(),
                $now->copy()->endOfDay(),
            ],
            '30d' => [
                $now->copy()->subDays(29)->startOfDay(),
                $now->copy()->endOfDay(),
            ],
            default => [
                $now->copy()->subDays(6)->startOfDay(),
                $now->copy()->endOfDay(),
            ],
        };
    }

    /**
     * Prépare les structures de données JSON nécessaires aux graphiques côté navigateur.
     *
     * @param  array<string, mixed>  $raw
     * @return array<string, mixed>
     */
    protected function buildChartData(array $raw): array
    {
        // 1. Tendance journalière
        $dailyLabels = [];
        $dailyTickets = [];
        $dailyServed = [];
        $dailyAbsent = [];

        /** @var array<int, array{date: string, label: string, tickets: int, served: int, absent: int}> $dailyTrend */
        $dailyTrend = $raw['daily_trend'] ?? [];
        foreach ($dailyTrend as $day) {
            $dailyLabels[] = $day['label'];
            $dailyTickets[] = $day['tickets'];
            $dailyServed[] = $day['served'];
            $dailyAbsent[] = $day['absent'];
        }

        // 2. Trafic horaire
        $hourlyLabels = [];
        $hourlyCounts = [];

        /** @var array<int, array{hour: string, label: string, count: int}> $hourlyTraffic */
        $hourlyTraffic = $raw['hourly_traffic'] ?? [];
        foreach ($hourlyTraffic as $hour) {
            $hourlyLabels[] = $hour['label'];
            $hourlyCounts[] = $hour['count'];
        }

        // 3. Répartition par organisation
        $orgLabels = [];
        $orgTickets = [];
        $orgServed = [];

        /** @var array<int, array{name: string, slug: string, tickets: int, served: int, service_rate: float}> $orgActivity */
        $orgActivity = $raw['organization_activity'] ?? [];
        foreach ($orgActivity as $org) {
            $orgLabels[] = $org['name'];
            $orgTickets[] = $org['tickets'];
            $orgServed[] = $org['served'];
        }

        return [
            'daily' => [
                'labels' => $dailyLabels,
                'series' => [
                    ['name' => 'Émis', 'data' => $dailyTickets, 'color' => '#1A365D'],
                    ['name' => 'Servis', 'data' => $dailyServed, 'color' => '#10B981'],
                    ['name' => 'Absents', 'data' => $dailyAbsent, 'color' => '#EF4444'],
                ],
            ],
            'hourly' => [
                'labels' => $hourlyLabels,
                'counts' => $hourlyCounts,
            ],
            'organizations' => [
                'labels' => $orgLabels,
                'tickets' => $orgTickets,
                'served' => $orgServed,
            ],
        ];
    }
}
