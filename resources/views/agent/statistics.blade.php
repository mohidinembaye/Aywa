@extends('layouts.agent')

@section('title', 'Statistiques et affluence — Espace Agent AYWA')
@section('header_title', 'Statistiques et affluence')

@section('content')
@php
    $completionRate = $metrics['total'] > 0 ? round(($metrics['served'] / $metrics['total']) * 100, 1) : 0;
    $hourlyArrivals = collect($hourlyArrivals)->sortKeys();
    $maxHourly = $hourlyArrivals->isNotEmpty() ? max($hourlyArrivals->max(), 1) : 1;
    $statusRows = [
        ['En attente', 'Usagers enregistrés dans la file, en attente d’appel', $metrics['waiting'], 'badge-info'],
        ['Appelé', 'Usagers appelés au guichet, pendant le délai de grâce', $metrics['called'], 'badge-warn'],
        ['En service', 'Prise en charge active par un agent', $metrics['serving'], 'badge-info'],
        ['Servi', 'Traitement achevé au guichet', $metrics['served'], 'badge-success'],
        ['Absent', 'Usager non présenté après appel', $metrics['absent'], 'badge-danger'],
        ['Expiré', 'Délai de présence dépassé', $metrics['expired'], 'badge-danger'],
        ['Annulé', 'Désistement volontaire de l’usager', $metrics['cancelled'], ''],
    ];
@endphp

<header class="panel-head agent-page-head">
    <div>
        <h1>Statistiques &amp; Affluence</h1>
        <p>Indicateurs de performance, volume de traitement et fréquentation horaire.</p>
    </div>
    <a href="{{ route('agent.tickets.index') }}" class="btn btn-secondary btn-sm">
        <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#arrow-left"></use></svg>
        Retour au guichet
    </a>
</header>

<section class="card agent-stat-filter-card">
    <form method="GET" action="{{ route('agent.statistics') }}" class="agent-stat-filter">
        <div class="field agent-stat-filter-queue">
            <label class="field-label" for="queue_id">File d’attente</label>
            <select class="select" id="queue_id" name="queue_id" onchange="this.form.submit()">
                @forelse ($queues as $queue)
                    <option value="{{ $queue->id }}" @selected($selectedQueue && $selectedQueue->id === $queue->id)>
                        {{ $queue->service?->establishment?->name ?? 'Établissement' }} — {{ $queue->service?->name ?? 'Service' }} ({{ $queue->date?->format('d/m/Y') }})
                    </option>
                @empty
                    <option value="">Aucune file disponible</option>
                @endforelse
            </select>
        </div>
        <div class="field agent-stat-filter-date">
            <label class="field-label" for="date">Date</label>
            <input class="input" type="date" id="date" name="date" value="{{ $selectedDate }}" onchange="this.form.submit()">
        </div>
        <button type="submit" class="btn btn-primary">Actualiser</button>
    </form>
</section>

<section class="agent-statistics-grid" aria-label="Indicateurs de performance">
    <article class="agent-stat-card">
        <h2>Total de tickets émis</h2>
        <strong class="agent-stat-value">{{ $metrics['total'] }}</strong>
        <p>En attente : <strong>{{ $metrics['waiting'] }}</strong></p>
    </article>
    <article class="agent-stat-card">
        <h2>Usagers servis</h2>
        <strong class="agent-stat-value is-success">{{ $metrics['served'] }}</strong>
        <p>Taux de complétion : <strong>{{ $completionRate }} %</strong></p>
    </article>
    <article class="agent-stat-card">
        <h2>Absents et expirés</h2>
        <strong class="agent-stat-value is-danger">{{ $metrics['absent'] + $metrics['expired'] }}</strong>
        <p>Dont annulés par l’usager : <strong>{{ $metrics['cancelled'] }}</strong></p>
    </article>
    <article class="agent-stat-card">
        <h2>Durées moyennes</h2>
        <strong class="agent-stat-value agent-stat-value-sm">{{ $metrics['avg_wait_minutes'] }} min</strong>
        <p>Attente · <strong>{{ $metrics['avg_service_minutes'] }} min</strong> de service</p>
    </article>
</section>

<section class="card agent-statistics-card">
    <header class="card-head">
        <h2>Répartition Horaire de l’affluence</h2>
    </header>
    <div class="agent-hour-chart" role="img" aria-label="Tickets enregistrés par heure">
        @forelse ($hourlyArrivals as $hour => $count)
            @php $barHeight = max(round(($count / $maxHourly) * 100), 4); @endphp
            <div class="agent-hour-column" title="{{ $hour }} : {{ $count }} ticket(s)">
                <span class="agent-hour-count">{{ $count ?: '' }}</span>
                <span class="agent-hour-bar {{ $count === 0 ? 'is-empty' : '' }}" style="--bar-height: {{ $barHeight }}%"></span>
                <span class="agent-hour-label">{{ $hour }}</span>
            </div>
        @empty
            <p class="agent-work-empty">Aucune donnée horaire d’affluence enregistrée pour cette journée.</p>
        @endforelse
    </div>
</section>

<section class="card agent-statistics-card">
    <header class="card-head">
        <h2>Décompte détaillé par statut</h2>
    </header>
    <div class="table-wrap">
        <table class="table agent-statistics-table">
            <thead>
                <tr>
                    <th scope="col">Statut</th>
                    <th scope="col">Description</th>
                    <th scope="col" class="cell-actions">Tickets</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($statusRows as [$label, $description, $count, $badgeClass])
                    <tr>
                        <td><span class="badge {{ $badgeClass }}">{{ $label }}</span></td>
                        <td>{{ $description }}</td>
                        <td class="cell-actions agent-ticket-count">{{ $count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
