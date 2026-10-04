<?php

namespace App\Reports\Contracts;

use Carbon\CarbonInterface;

/**
 * ReportProviderInterface - Contrat d'accès aux rapports et agrégats statistiques.
 *
 * Définit le contrat d'échange de données entre le module d'administration I11
 * et le générateur de rapports statistiques (prévu dans I9).
 * Permet l'interchangeabilité immédiate entre le Fake temporaire et l'implémentation réelle de I9.
 */
interface ReportProviderInterface
{
    /**
     * Fournit les données statistiques agrégées pour une période donnée.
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
    public function getAggregatedStatistics(string $period, CarbonInterface $startDate, CarbonInterface $endDate): array;
}
