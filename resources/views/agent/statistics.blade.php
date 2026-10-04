@extends('layouts.app')

@section('title', "Statistiques & Affluence Journalière · Espace Agent")

@section('content')
<div style="max-width: 1200px; margin: 32px auto; padding: 0 20px;">

    <!-- En-tête -->
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px;">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 4px;">
                <h1 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin: 0;">
                    Statistiques & Affluence
                </h1>
                <span style="font-size: 0.75rem; font-weight: 700; background: #E0E7FF; color: #4338CA; padding: 4px 10px; border-radius: 9999px;">
                    Incrément 9
                </span>
            </div>
            <p style="font-size: 0.9rem; color: #64748B; margin: 0;">
                Indicateurs de performance, volume de traitement et affluence horaire.
            </p>
        </div>

        <div style="display: flex; gap: 10px;">
            <a href="{{ route('agent.tickets.index') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; background: #F1F5F9; color: #334155; font-weight: 600; font-size: 0.88rem; text-decoration: none; border: 1px solid #E2E8F0;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Retour au Guichet
            </a>
        </div>
    </div>

    <!-- Barre de filtres (File & Date) -->
    <div style="background: #ffffff; border-radius: 14px; border: 1px solid #E2E8F0; padding: 16px 20px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
        <form method="GET" action="{{ route('agent.statistics') }}" style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 16px;">
            <div style="flex: 1; min-width: 240px;">
                <label for="queue_id" style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 6px;">
                    File d'attente :
                </label>
                <select id="queue_id" name="queue_id" style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1.5px solid #CBD5E1; font-size: 0.9rem; color: #0F172A; background: #FFFFFF;" onchange="this.form.submit()">
                    @forelse($queues as $q)
                        <option value="{{ $q->id }}" {{ $selectedQueue && $selectedQueue->id === $q->id ? 'selected' : '' }}>
                            {{ $q->service?->establishment?->name ?? 'Établissement' }} — {{ $q->service?->name ?? 'Service' }} ({{ $q->date?->format('d/m/Y') }})
                        </option>
                    @empty
                        <option value="">Aucune file disponible</option>
                    @endforelse
                </select>
            </div>

            <div style="width: 180px;">
                <label for="date" style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 6px;">
                    Date :
                </label>
                <input type="date" id="date" name="date" value="{{ $selectedDate }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border-radius: 8px; border: 1.5px solid #CBD5E1; font-size: 0.9rem; color: #0F172A;" onchange="this.form.submit()">
            </div>

            <div>
                <button type="submit" style="padding: 10px 20px; border-radius: 8px; background: #0F172A; color: #FFFFFF; font-weight: 700; font-size: 0.88rem; border: none; cursor: pointer;">
                    Actualiser
                </button>
            </div>
        </form>
    </div>

    <!-- Grille des 4 KPI clés -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <!-- KPI 1 : Total tickets -->
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #E2E8F0; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #64748B; margin-bottom: 8px;">
                Total Tickets Émis
            </div>
            <div style="font-size: 2.2rem; font-weight: 800; color: #0F172A; line-height: 1;">
                {{ $metrics['total'] }}
            </div>
            <div style="font-size: 0.82rem; color: #64748B; margin-top: 8px;">
                En attente active : <strong style="color: #2563EB;">{{ $metrics['waiting'] }}</strong>
            </div>
        </div>

        <!-- KPI 2 : Usagers servis -->
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #E2E8F0; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #059669; margin-bottom: 8px;">
                Usagers Servis
            </div>
            <div style="font-size: 2.2rem; font-weight: 800; color: #059669; line-height: 1;">
                {{ $metrics['served'] }}
            </div>
            @php
                $completionRate = $metrics['total'] > 0 ? round(($metrics['served'] / $metrics['total']) * 100, 1) : 0;
            @endphp
            <div style="font-size: 0.82rem; color: #64748B; margin-top: 8px;">
                Taux de complétion : <strong>{{ $completionRate }}%</strong>
            </div>
        </div>

        <!-- KPI 3 : Absents & Pertes -->
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #E2E8F0; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #DC2626; margin-bottom: 8px;">
                Absents / Expirés
            </div>
            <div style="font-size: 2.2rem; font-weight: 800; color: #DC2626; line-height: 1;">
                {{ $metrics['absent'] + $metrics['expired'] }}
            </div>
            <div style="font-size: 0.82rem; color: #64748B; margin-top: 8px;">
                Dont annulés usager : <strong>{{ $metrics['cancelled'] }}</strong>
            </div>
        </div>

        <!-- KPI 4 : Durées moyennes -->
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #E2E8F0; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #D97706; margin-bottom: 8px;">
                Temps Moyens
            </div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #0F172A; line-height: 1.2;">
                ⏳ {{ $metrics['avg_wait_minutes'] }} min <span style="font-size: 0.8rem; color: #64748B; font-weight: 600;">(attente)</span>
            </div>
            <div style="font-size: 0.88rem; font-weight: 700; color: #475569; margin-top: 6px;">
                ⏱️ {{ $metrics['avg_service_minutes'] }} min <span style="font-size: 0.8rem; color: #64748B; font-weight: 500;">(service guichet)</span>
            </div>
        </div>
    </div>

    <!-- Graphique d'affluence horaire (8h à 18h) -->
    <div style="background: #ffffff; border-radius: 16px; border: 1px solid #E2E8F0; padding: 24px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
        <h2 style="font-size: 1.15rem; font-weight: 800; color: #0F172A; margin: 0 0 16px 0;">
            📊 Répartition Horaire de l'Affluence
        </h2>

        @php
            $maxHourly = !empty($hourlyArrivals) ? max(max(array_values($hourlyArrivals)), 1) : 1;
        @endphp

        <div style="display: flex; align-items: flex-end; gap: 12px; height: 180px; padding: 16px 0 8px; border-bottom: 2px solid #E2E8F0; overflow-x: auto;">
            @forelse($hourlyArrivals as $hour => $count)
                @php
                    $pct = round(($count / $maxHourly) * 100);
                    $barHeight = max($pct, 4);
                @endphp
                <div style="flex: 1; min-width: 40px; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%;">
                    <span style="font-size: 0.72rem; font-weight: 700; color: #475569; margin-bottom: 4px;">
                        {{ $count > 0 ? $count : '' }}
                    </span>
                    <div style="width: 100%; max-width: 28px; height: {{ $barHeight }}%; background: {{ $count > 0 ? '#2563EB' : '#E2E8F0' }}; border-radius: 6px 6px 0 0; transition: height 0.3s ease;"></div>
                    <span style="font-size: 0.72rem; color: #64748B; margin-top: 8px; font-weight: 600;">
                        {{ $hour }}
                    </span>
                </div>
            @empty
                <p style="font-size: 0.88rem; color: #94A3B8; text-align: center; width: 100%;">
                    Aucune donnée horaire d'affluence enregistrée pour cette journée.
                </p>
            @endforelse
        </div>
    </div>

    <!-- Tableau détaillé par statut -->
    <div style="background: #ffffff; border-radius: 16px; border: 1px solid #E2E8F0; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
        <h2 style="font-size: 1.15rem; font-weight: 800; color: #0F172A; margin: 0 0 16px 0;">
            📋 Décompte Détaillé par Statut
        </h2>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                <thead>
                    <tr style="border-bottom: 2px solid #E2E8F0; color: #64748B;">
                        <th style="padding: 10px 16px;">Statut</th>
                        <th style="padding: 10px 16px;">Description</th>
                        <th style="padding: 10px 16px; text-align: right;">Nombre de Tickets</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #F1F5F9;">
                        <td style="padding: 12px 16px; font-weight: 700; color: #2563EB;">En attente</td>
                        <td style="padding: 12px 16px; color: #64748B;">Usagers enregistrés dans la file, en attente d'appel</td>
                        <td style="padding: 12px 16px; text-align: right; font-weight: 800;">{{ $metrics['waiting'] }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #F1F5F9;">
                        <td style="padding: 12px 16px; font-weight: 700; color: #D97706;">Appelé</td>
                        <td style="padding: 12px 16px; color: #64748B;">Usagers actuellement appelés au guichet (délai de grâce)</td>
                        <td style="padding: 12px 16px; text-align: right; font-weight: 800;">{{ $metrics['called'] }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #F1F5F9;">
                        <td style="padding: 12px 16px; font-weight: 700; color: #7C3AED;">En service</td>
                        <td style="padding: 12px 16px; color: #64748B;">Prise en charge active en cours par un agent</td>
                        <td style="padding: 12px 16px; text-align: right; font-weight: 800;">{{ $metrics['serving'] }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #F1F5F9;">
                        <td style="padding: 12px 16px; font-weight: 700; color: #059669;">Servi</td>
                        <td style="padding: 12px 16px; color: #64748B;">Traitement achevé au guichet avec succès</td>
                        <td style="padding: 12px 16px; text-align: right; font-weight: 800;">{{ $metrics['served'] }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #F1F5F9;">
                        <td style="padding: 12px 16px; font-weight: 700; color: #DC2626;">Absent</td>
                        <td style="padding: 12px 16px; color: #64748B;">Non présenté au guichet après appel de l'agent</td>
                        <td style="padding: 12px 16px; text-align: right; font-weight: 800;">{{ $metrics['absent'] }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #F1F5F9;">
                        <td style="padding: 12px 16px; font-weight: 700; color: #9333EA;">Expiré</td>
                        <td style="padding: 12px 16px; color: #64748B;">Délai de présence dépassé automatiquement par le scheduler</td>
                        <td style="padding: 12px 16px; text-align: right; font-weight: 800;">{{ $metrics['expired'] }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 16px; font-weight: 700; color: #64748B;">Annulé</td>
                        <td style="padding: 12px 16px; color: #64748B;">Désistement volontaire de la place par l'usager</td>
                        <td style="padding: 12px 16px; text-align: right; font-weight: 800;">{{ $metrics['cancelled'] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
