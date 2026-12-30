@extends('admin.layout')

@section('admin_title', 'Vue globale — Statistiques de la plateforme')

@section('admin_content')
<!-- SÉLECTEUR DE PÉRIODE & STATUT -->
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
    <div>
        <p style="margin: 0; color: #64748b; font-size: 0.9rem;">
            Analyse consolidée du <strong>{{ $stats->startDate }}</strong> au <strong>{{ $stats->endDate }}</strong>
        </p>
    </div>

    <!-- SÉLECTEUR DE PÉRIODE -->
    <form method="GET" action="{{ route('admin.dashboard') }}" style="display: flex; align-items: center; flex-wrap: wrap; gap: 0.5rem; width: 100%;">
        <label for="admin-period-select" style="font-size: 0.8rem; font-weight: 700; color: #475569;">Période :</label>
        <select id="admin-period-select" name="period" class="select" onchange="this.form.submit()" style="flex: 1 1 170px; max-width: 100%; background: #ffffff;">
            <option value="today" @selected($activePeriod === 'today')>Aujourd'hui</option>
            <option value="7d" @selected($activePeriod === '7d')>7 derniers jours</option>
            <option value="30d" @selected($activePeriod === '30d')>30 derniers jours</option>
        </select>
    </form>
</div>

@if(!empty($metrics))
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 180px), 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1rem 1.25rem;">
        <div style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Organisations</div>
        <div style="font-size: 1.4rem; font-weight: 800; color: #0f172a;">{{ $metrics['active_organizations'] ?? 0 }} / {{ $metrics['total_organizations'] ?? 0 }}</div>
    </div>
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1rem 1.25rem;">
        <div style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Établissements</div>
        <div style="font-size: 1.4rem; font-weight: 800; color: #0f172a;">{{ $metrics['total_establishments'] ?? 0 }}</div>
    </div>
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1rem 1.25rem;">
        <div style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Agents / Hôtes</div>
        <div style="font-size: 1.4rem; font-weight: 800; color: #0f172a;">{{ $metrics['total_agents'] ?? 0 }} / {{ $metrics['total_hosts'] ?? 0 }}</div>
    </div>
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1rem 1.25rem;">
        <div style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Files / Tickets du jour</div>
        <div style="font-size: 1.4rem; font-weight: 800; color: #0f172a;">{{ $metrics['today_queues'] ?? 0 }} / {{ $metrics['today_tickets'] ?? 0 }}</div>
    </div>
</div>
@endif

<!-- CARTES INDICATEURS CLÉS (KPIS) -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
    <!-- TOTAL TICKETS -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
            <span style="font-size: 0.85rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Tickets / Jour</span>
            <div style="width: 36px; height: 36px; border-radius: 0.5rem; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center;">
                <i class="ri-ticket-2-line" style="font-size: 1.2rem;"></i>
            </div>
        </div>
        <div style="font-size: 2rem; font-weight: 800; color: #0f172a; line-height: 1;">{{ number_format($stats->ticketsCount) }}</div>
        <div style="margin-top: 0.5rem; font-size: 0.8rem; color: #64748b;">Total émis sur la période</div>
    </div>

    <!-- TICKETS SERVIS -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
            <span style="font-size: 0.85rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Tickets servis</span>
            <div style="width: 36px; height: 36px; border-radius: 0.5rem; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center;">
                <i class="ri-checkbox-circle-line" style="font-size: 1.2rem;"></i>
            </div>
        </div>
        <div style="font-size: 2rem; font-weight: 800; color: #10b981; line-height: 1;">{{ number_format($stats->servedCount) }}</div>
        <div style="margin-top: 0.5rem; font-size: 0.8rem; color: #10b981; font-weight: 600;">
            Taux de service : {{ $stats->serviceRate() }}%
        </div>
    </div>

    <!-- TICKETS ABSENTS -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
            <span style="font-size: 0.85rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Tickets absents</span>
            <div style="width: 36px; height: 36px; border-radius: 0.5rem; background: #fef2f2; color: #ef4444; display: flex; align-items: center; justify-content: center;">
                <i class="ri-user-unfollow-line" style="font-size: 1.2rem;"></i>
            </div>
        </div>
        <div style="font-size: 2rem; font-weight: 800; color: #ef4444; line-height: 1;">{{ number_format($stats->absentCount) }}</div>
        <div style="margin-top: 0.5rem; font-size: 0.8rem; color: #ef4444; font-weight: 600;">
            Taux de non-présentation : {{ $stats->absenceRate() }}%
        </div>
    </div>

    <!-- TEMPS D'ATTENTE MOYEN -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
            <span style="font-size: 0.85rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Attente moyenne</span>
            <div style="width: 36px; height: 36px; border-radius: 0.5rem; background: #fff7ed; color: #f97316; display: flex; align-items: center; justify-content: center;">
                <i class="ri-time-line" style="font-size: 1.2rem;"></i>
            </div>
        </div>
        <div style="font-size: 2rem; font-weight: 800; color: #0f172a; line-height: 1;">{{ $stats->averageWaitTimeMinutes }} <span style="font-size: 1.1rem; font-weight: 600; color: #64748b;">min</span></div>
        <div style="margin-top: 0.5rem; font-size: 0.8rem; color: #64748b;">Délai moyen d'accès au guichet</div>
    </div>
</div>

<!-- SECTION GRAPHIQUES CÔTÉ CLIENT -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 480px), 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <!-- GRAPHIQUE 1 : TENDANCE JOURNALIÈRE -->
    <div style="min-width: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h3 style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin: 0;">Évolution des tickets</h3>
            <div style="display: flex; gap: 0.75rem; font-size: 0.75rem;">
                <span style="display: flex; align-items: center; gap: 0.25rem;"><span style="width: 10px; height: 10px; border-radius: 2px; background: #1a365d;"></span> Total</span>
                <span style="display: flex; align-items: center; gap: 0.25rem;"><span style="width: 10px; height: 10px; border-radius: 2px; background: #10b981;"></span> Servis</span>
                <span style="display: flex; align-items: center; gap: 0.25rem;"><span style="width: 10px; height: 10px; border-radius: 2px; background: #ef4444;"></span> Absents</span>
            </div>
        </div>
        <div id="dailyTrendChartContainer" style="width: 100%; height: 240px; position: relative;">
            <svg id="dailyTrendSvg" width="100%" height="240" viewBox="0 0 500 240" preserveAspectRatio="none" style="overflow: visible;"></svg>
        </div>
    </div>

    <!-- GRAPHIQUE 2 : TRAFIC HORAIRE -->
    <div style="min-width: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h3 style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin: 0;">Trafic horaire moyen</h3>
            <span style="font-size: 0.75rem; color: #64748b;">Distribution sur la journée</span>
        </div>
        <div id="hourlyTrafficChartContainer" style="width: 100%; height: 240px; position: relative;">
            <svg id="hourlyTrafficSvg" width="100%" height="240" viewBox="0 0 500 240" preserveAspectRatio="none" style="overflow: visible;"></svg>
        </div>
    </div>
</div>

<!-- SECTION ACTIVITÉ PAR ORGANISATION -->
<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <h3 style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin: 0 0 1.25rem 0;">Activité par organisation</h3>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0; color: #64748b; font-size: 0.8rem; text-transform: uppercase;">
                    <th style="padding: 0.75rem 1rem;">Organisation</th>
                    <th style="padding: 0.75rem 1rem; text-align: right;">Tickets traités</th>
                    <th style="padding: 0.75rem 1rem; text-align: right;">Tickets servis</th>
                    <th style="padding: 0.75rem 1rem;">Taux de service</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats->organizationActivity as $org)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 1rem; font-weight: 600; color: #0f172a;">
                        {{ $org['name'] }}
                    </td>
                    <td style="padding: 1rem; text-align: right; color: #334155; font-weight: 600;">
                        {{ number_format($org['tickets']) }}
                    </td>
                    <td style="padding: 1rem; text-align: right; color: #10b981; font-weight: 600;">
                        {{ number_format($org['served']) }}
                    </td>
                    <td style="padding: 1rem; min-width: 180px;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="flex: 1; height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                                <div style="width: {{ $org['service_rate'] }}%; height: 100%; background: #10b981; border-radius: 999px;"></div>
                            </div>
                            <span style="font-size: 0.8rem; font-weight: 700; color: #334155; min-width: 45px;">{{ $org['service_rate'] }}%</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding: 2rem; text-align: center; color: #94a3b8;">
                        Aucune activité enregistrée sur cette période.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- SCRIPT DE RENDU GRAPHIQUE CÔTÉ CLIENT (AUCUNE DÉPENDANCE REQUISE) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartPayload = @json($stats->chartData);

    // 1. Rendu SVG : Tendance journalière (barres groupées)
    function renderDailyTrend() {
        const svg = document.getElementById('dailyTrendSvg');
        if (!svg || !chartPayload.daily) return;

        const labels = chartPayload.daily.labels || [];
        const series = chartPayload.daily.series || [];
        if (labels.length === 0) return;

        const width = 500;
        const height = 220;
        const margin = { top: 20, right: 20, bottom: 30, left: 30 };
        const chartW = width - margin.left - margin.right;
        const chartH = height - margin.top - margin.bottom;

        // Calcul du maximum
        let maxVal = 10;
        series.forEach(s => {
            s.data.forEach(v => { if (v > maxVal) maxVal = v; });
        });
        maxVal = Math.ceil(maxVal * 1.15);

        let svgHtml = '';
        // Lignes de repère
        for (let i = 0; i <= 4; i++) {
            const y = margin.top + (chartH / 4) * i;
            const val = Math.round(maxVal - (maxVal / 4) * i);
            svgHtml += `<line x1="${margin.left}" y1="${y}" x2="${width - margin.right}" y2="${y}" stroke="#f1f5f9" stroke-width="1"/>`;
            svgHtml += `<text x="${margin.left - 6}" y="${y + 4}" fill="#94a3b8" font-size="10" text-anchor="end">${val}</text>`;
        }

        // Barres
        const groupW = chartW / labels.length;
        const barW = Math.max(4, Math.min(16, (groupW - 10) / series.length));

        labels.forEach((label, lIdx) => {
            const groupX = margin.left + lIdx * groupW;
            series.forEach((s, sIdx) => {
                const val = s.data[lIdx] || 0;
                const barH = (val / maxVal) * chartH;
                const barX = groupX + (groupW - (barW * series.length)) / 2 + sIdx * barW;
                const barY = margin.top + chartH - barH;
                svgHtml += `<rect x="${barX}" y="${barY}" width="${barW - 2}" height="${barH}" fill="${s.color}" rx="2"/>`;
            });
            // Label axe X
            svgHtml += `<text x="${groupX + groupW / 2}" y="${height - 8}" fill="#64748b" font-size="10" text-anchor="middle">${label}</text>`;
        });

        svg.innerHTML = svgHtml;
    }

    // 2. Rendu SVG : Trafic horaire (histogramme)
    function renderHourlyTraffic() {
        const svg = document.getElementById('hourlyTrafficSvg');
        if (!svg || !chartPayload.hourly) return;

        const labels = chartPayload.hourly.labels || [];
        const counts = chartPayload.hourly.counts || [];
        if (labels.length === 0) return;

        const width = 500;
        const height = 220;
        const margin = { top: 20, right: 20, bottom: 30, left: 30 };
        const chartW = width - margin.left - margin.right;
        const chartH = height - margin.top - margin.bottom;

        let maxVal = 10;
        counts.forEach(v => { if (v > maxVal) maxVal = v; });
        maxVal = Math.ceil(maxVal * 1.15);

        let svgHtml = '';
        for (let i = 0; i <= 4; i++) {
            const y = margin.top + (chartH / 4) * i;
            const val = Math.round(maxVal - (maxVal / 4) * i);
            svgHtml += `<line x1="${margin.left}" y1="${y}" x2="${width - margin.right}" y2="${y}" stroke="#f1f5f9" stroke-width="1"/>`;
            svgHtml += `<text x="${margin.left - 6}" y="${y + 4}" fill="#94a3b8" font-size="10" text-anchor="end">${val}</text>`;
        }

        const barW = chartW / labels.length;
        labels.forEach((label, idx) => {
            const val = counts[idx] || 0;
            const barH = (val / maxVal) * chartH;
            const barX = margin.left + idx * barW + 4;
            const barY = margin.top + chartH - barH;

            svgHtml += `<rect x="${barX}" y="${barY}" width="${barW - 8}" height="${barH}" fill="#3b82f6" rx="3"/>`;
            svgHtml += `<text x="${barX + (barW - 8) / 2}" y="${height - 8}" fill="#64748b" font-size="10" text-anchor="middle">${label}</text>`;
        });

        svg.innerHTML = svgHtml;
    }

    renderDailyTrend();
    renderHourlyTraffic();
});
</script>
@endsection
