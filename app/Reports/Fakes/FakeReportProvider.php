<?php

namespace App\Reports\Fakes;

use App\Reports\Contracts\ReportProviderInterface;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * FakeReportProvider - Simulation temporaire du fournisseur de rapports I9.
 *
 * ATTENTION : Fake temporaire utilisé en attendant l'implémentation réelle de I9.
 *
 * Ce Fake ne contient aucune logique réelle de génération des rapports ou de jobs.
 * Il respecte strictement le contrat ReportProviderInterface et fournit des données
 * réalistes permettant le développement, la validation et les tests du dashboard I11.
 *
 * Il sera directement remplacé par l'implémentation concrète de I9 via la liaison
 * de conteneur dans AdminServiceProvider lors du merge de l'incrément I9.
 */
class FakeReportProvider implements ReportProviderInterface
{
    /**
     * @var array<string, mixed>|null
     */
    protected ?array $customData = null;

    /**
     * Permet aux tests de surcharger les données retournées par le fake.
     *
     * @param  array<string, mixed>|null  $data
     */
    public function setCustomData(?array $data): void
    {
        $this->customData = $data;
    }

    /**
     * Fournit les données statistiques agrégées simulées pour une période donnée.
     *
     * @param  string  $period  Identifiant de la période ('today', '7d', '30d', etc.)
     * @param  CarbonInterface  $startDate  Date de début de la fenêtre d'analyse
     * @param  CarbonInterface  $endDate  Date de fin de la fenêtre d'analyse
     * @return array{
     *     tickets_count: int,
     *     served_count: int,
     *     absent_count: int,
     *     cancelled_count: int,
     *     waiting_count: int,
     *     average_wait_time_minutes: float,
     *     daily_trend: array<int, array{date: string, label: string, tickets: int, served: int, absent: int}>,
     *     hourly_traffic: array<int, array{hour: string, label: string, count: int}>,
     *     organization_activity: array<int, array{name: string, slug: string, tickets: int, served: int, service_rate: float}>
     * }
     */
    public function getAggregatedStatistics(string $period, CarbonInterface $startDate, CarbonInterface $endDate): array
    {
        if ($this->customData !== null) {
            /** @var array{tickets_count: int, served_count: int, absent_count: int, cancelled_count: int, waiting_count: int, average_wait_time_minutes: float, daily_trend: array<int, array{date: string, label: string, tickets: int, served: int, absent: int}>, hourly_traffic: array<int, array{hour: string, label: string, count: int}>, organization_activity: array<int, array{name: string, slug: string, tickets: int, served: int, service_rate: float}>} $custom */
            $custom = $this->customData;

            return $custom;
        }

        return match ($period) {
            'today' => $this->generateTodayData($startDate),
            '30d' => $this->generateThirtyDaysData($startDate, $endDate),
            default => $this->generateSevenDaysData($startDate, $endDate),
        };
    }

    /**
     * Données simulées pour la journée en cours ('today').
     *
     * @return array{
     *     tickets_count: int,
     *     served_count: int,
     *     absent_count: int,
     *     cancelled_count: int,
     *     waiting_count: int,
     *     average_wait_time_minutes: float,
     *     daily_trend: array<int, array{date: string, label: string, tickets: int, served: int, absent: int}>,
     *     hourly_traffic: array<int, array{hour: string, label: string, count: int}>,
     *     organization_activity: array<int, array{name: string, slug: string, tickets: int, served: int, service_rate: float}>
     * }
     */
    protected function generateTodayData(CarbonInterface $date): array
    {
        $todayStr = $date->format('Y-m-d');
        $label = $date->format('d/m');

        return [
            'tickets_count' => 64,
            'served_count' => 52,
            'absent_count' => 6,
            'cancelled_count' => 3,
            'waiting_count' => 3,
            'average_wait_time_minutes' => 12.8,
            'daily_trend' => [
                [
                    'date' => $todayStr,
                    'label' => $label,
                    'tickets' => 64,
                    'served' => 52,
                    'absent' => 6,
                ],
            ],
            'hourly_traffic' => [
                ['hour' => '08:00', 'label' => '08h', 'count' => 4],
                ['hour' => '09:00', 'label' => '09h', 'count' => 11],
                ['hour' => '10:00', 'label' => '10h', 'count' => 14],
                ['hour' => '11:00', 'label' => '11h', 'count' => 12],
                ['hour' => '12:00', 'label' => '12h', 'count' => 7],
                ['hour' => '13:00', 'label' => '13h', 'count' => 5],
                ['hour' => '14:00', 'label' => '14h', 'count' => 6],
                ['hour' => '15:00', 'label' => '15h', 'count' => 3],
                ['hour' => '16:00', 'label' => '16h', 'count' => 2],
            ],
            'organization_activity' => [
                ['name' => 'CBAO Groupe Attijariwafa bank', 'slug' => 'cbao', 'tickets' => 38, 'served' => 32, 'service_rate' => 84.2],
                ['name' => 'Banque de l\'Habitat du Sénégal', 'slug' => 'bhs', 'tickets' => 26, 'served' => 20, 'service_rate' => 76.9],
            ],
        ];
    }

    /**
     * Données simulées pour les 7 derniers jours ('7d').
     *
     * @return array{
     *     tickets_count: int,
     *     served_count: int,
     *     absent_count: int,
     *     cancelled_count: int,
     *     waiting_count: int,
     *     average_wait_time_minutes: float,
     *     daily_trend: array<int, array{date: string, label: string, tickets: int, served: int, absent: int}>,
     *     hourly_traffic: array<int, array{hour: string, label: string, count: int}>,
     *     organization_activity: array<int, array{name: string, slug: string, tickets: int, served: int, service_rate: float}>
     * }
     */
    protected function generateSevenDaysData(CarbonInterface $startDate, CarbonInterface $endDate): array
    {
        $daily = [];
        $sampleVolumes = [48, 55, 62, 59, 71, 45, 64];
        $sampleServed = [40, 47, 51, 50, 60, 38, 52];
        $sampleAbsent = [5, 4, 7, 5, 6, 4, 6];

        $current = Carbon::parse($startDate);
        $idx = 0;
        while ($current->lte($endDate) && $idx < 7) {
            $daily[] = [
                'date' => $current->format('Y-m-d'),
                'label' => $current->format('d/m'),
                'tickets' => $sampleVolumes[$idx],
                'served' => $sampleServed[$idx],
                'absent' => $sampleAbsent[$idx],
            ];
            $current->addDay();
            $idx++;
        }

        return [
            'tickets_count' => 404,
            'served_count' => 338,
            'absent_count' => 37,
            'cancelled_count' => 19,
            'waiting_count' => 10,
            'average_wait_time_minutes' => 14.5,
            'daily_trend' => $daily,
            'hourly_traffic' => [
                ['hour' => '08:00', 'label' => '08h', 'count' => 28],
                ['hour' => '09:00', 'label' => '09h', 'count' => 64],
                ['hour' => '10:00', 'label' => '10h', 'count' => 88],
                ['hour' => '11:00', 'label' => '11h', 'count' => 76],
                ['hour' => '12:00', 'label' => '12h', 'count' => 42],
                ['hour' => '13:00', 'label' => '13h', 'count' => 30],
                ['hour' => '14:00', 'label' => '14h', 'count' => 38],
                ['hour' => '15:00', 'label' => '15h', 'count' => 24],
                ['hour' => '16:00', 'label' => '16h', 'count' => 14],
            ],
            'organization_activity' => [
                ['name' => 'CBAO Groupe Attijariwafa bank', 'slug' => 'cbao', 'tickets' => 238, 'served' => 204, 'service_rate' => 85.7],
                ['name' => 'Banque de l\'Habitat du Sénégal', 'slug' => 'bhs', 'tickets' => 166, 'served' => 134, 'service_rate' => 80.7],
            ],
        ];
    }

    /**
     * Données simulées pour les 30 derniers jours ('30d').
     *
     * @return array{
     *     tickets_count: int,
     *     served_count: int,
     *     absent_count: int,
     *     cancelled_count: int,
     *     waiting_count: int,
     *     average_wait_time_minutes: float,
     *     daily_trend: array<int, array{date: string, label: string, tickets: int, served: int, absent: int}>,
     *     hourly_traffic: array<int, array{hour: string, label: string, count: int}>,
     *     organization_activity: array<int, array{name: string, slug: string, tickets: int, served: int, service_rate: float}>
     * }
     */
    protected function generateThirtyDaysData(CarbonInterface $startDate, CarbonInterface $endDate): array
    {
        $daily = [];
        $current = Carbon::parse($startDate);
        $dayCount = 0;

        while ($current->lte($endDate) && $dayCount < 30) {
            $base = 45 + ($dayCount % 15);
            $daily[] = [
                'date' => $current->format('Y-m-d'),
                'label' => $current->format('d/m'),
                'tickets' => $base,
                'served' => (int) round($base * 0.84),
                'absent' => (int) round($base * 0.10),
            ];
            $current->addDay();
            $dayCount++;
        }

        return [
            'tickets_count' => 1560,
            'served_count' => 1310,
            'absent_count' => 156,
            'cancelled_count' => 74,
            'waiting_count' => 20,
            'average_wait_time_minutes' => 15.2,
            'daily_trend' => $daily,
            'hourly_traffic' => [
                ['hour' => '08:00', 'label' => '08h', 'count' => 110],
                ['hour' => '09:00', 'label' => '09h', 'count' => 245],
                ['hour' => '10:00', 'label' => '10h', 'count' => 330],
                ['hour' => '11:00', 'label' => '11h', 'count' => 290],
                ['hour' => '12:00', 'label' => '12h', 'count' => 170],
                ['hour' => '13:00', 'label' => '13h', 'count' => 125],
                ['hour' => '14:00', 'label' => '14h', 'count' => 145],
                ['hour' => '15:00', 'label' => '15h', 'count' => 95],
                ['hour' => '16:00', 'label' => '16h', 'count' => 50],
            ],
            'organization_activity' => [
                ['name' => 'CBAO Groupe Attijariwafa bank', 'slug' => 'cbao', 'tickets' => 920, 'served' => 782, 'service_rate' => 85.0],
                ['name' => 'Banque de l\'Habitat du Sénégal', 'slug' => 'bhs', 'tickets' => 640, 'served' => 528, 'service_rate' => 82.5],
            ],
        ];
    }
}
