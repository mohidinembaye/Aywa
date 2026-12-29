@extends('layouts.agent')

@section('title', 'Tableau de bord — Espace Agent AYWA')
@section('header_title', 'Tableau de bord')

@section('content')
<header class="panel-head agent-dashboard-head">
    <div>
        <h1>Tableau de bord</h1>
        <p>Supervision des établissements, services, collaborateurs et files d’attente.</p>
    </div>
    <div class="cluster agent-dashboard-actions">
        <a href="{{ route('agent.hosts.create') }}" class="btn btn-primary btn-sm">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#user-check"></use></svg>
            Nouvel hôte
        </a>
        <a href="{{ route('agent.planning.index') }}" class="btn btn-secondary btn-sm">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#calendar"></use></svg>
            Gérer la planification
        </a>
    </div>
</header>

<section class="agent-overview-grid" aria-label="Indicateurs de l’organisation">
    <article class="agent-stat-card">
        <div class="agent-stat-head">
            <h2>Établissements</h2>
            <span class="agent-stat-icon">
                <svg class="icon" aria-hidden="true"><use href="/icons.svg#building-2"></use></svg>
            </span>
        </div>
        <strong class="agent-stat-value">{{ $stats['establishments_count'] }}</strong>
        <a class="agent-stat-link" href="{{ route('agent.establishments.index') }}">Voir les établissements</a>
    </article>

    <article class="agent-stat-card">
        <div class="agent-stat-head">
            <h2>Services et guichets</h2>
            <span class="agent-stat-icon is-success">
                <svg class="icon" aria-hidden="true"><use href="/icons.svg#briefcase"></use></svg>
            </span>
        </div>
        <strong class="agent-stat-value">{{ $stats['services_count'] }}</strong>
        <a class="agent-stat-link" href="{{ route('agent.services.index') }}">Voir les services</a>
    </article>

    <article class="agent-stat-card">
        <div class="agent-stat-head">
            <h2>Hôtes d’accueil</h2>
            <span class="agent-stat-icon is-info">
                <svg class="icon" aria-hidden="true"><use href="/icons.svg#users"></use></svg>
            </span>
        </div>
        <strong class="agent-stat-value">{{ $stats['hosts_count'] }}</strong>
        <a class="agent-stat-link" href="{{ route('agent.hosts.index') }}">Gérer les hôtes</a>
    </article>

    <article class="agent-stat-card">
        <div class="agent-stat-head">
            <h2>Files ouvertes aujourd’hui</h2>
            <span class="agent-stat-icon is-signal">
                <svg class="icon" aria-hidden="true"><use href="/icons.svg#list"></use></svg>
            </span>
        </div>
        <strong class="agent-stat-value">{{ $stats['today_queues_count'] }}</strong>
        <a class="agent-stat-link" href="{{ route('agent.planning.index') }}">Voir les files</a>
    </article>
</section>

<section class="card agent-queues-card">
    <header class="agent-queues-head">
        <div>
            <h2>Files du jour</h2>
            <p>{{ \Carbon\Carbon::today('UTC')->translatedFormat('d F Y') }}</p>
        </div>
        <a href="{{ route('agent.planning.index') }}" class="btn btn-secondary btn-sm">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#plus"></use></svg>
            Ajouter une file
        </a>
    </header>

    @if ($todayQueues->isEmpty())
        <div class="agent-queues-empty">
            <svg class="icon icon-32" aria-hidden="true"><use href="/icons.svg#inbox"></use></svg>
            <p>Aucune file n’est ouverte aujourd’hui pour votre organisation.</p>
            <a href="{{ route('agent.planning.index') }}" class="btn btn-primary btn-sm">Ouvrir une file</a>
        </div>
    @else
        <div class="table-wrap agent-queue-table-wrap" role="region" aria-label="Files actives du jour" tabindex="0">
            <table class="table agent-queue-table">
                <thead>
                    <tr>
                        <th scope="col">Service</th>
                        <th scope="col">Établissement</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Tickets du jour</th>
                        <th scope="col" class="cell-actions">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($todayQueues as $queue)
                        <tr>
                            <td>
                                <span class="agent-service-prefix">{{ $queue->service?->prefix }}</span>
                                <strong>{{ $queue->service?->name }}</strong>
                            </td>
                            <td>{{ $queue->service?->establishment?->name }}</td>
                            <td>
                                @if ($queue->status === 'open')
                                    <span class="badge badge-success">Ouverte</span>
                                @elseif ($queue->status === 'paused')
                                    <span class="badge badge-warn">En pause</span>
                                @else
                                    <span class="badge">Fermée</span>
                                @endif
                            </td>
                            <td><span class="agent-ticket-count">{{ $queue->tickets->count() }}</span> tickets</td>
                            <td class="cell-actions">
                                @if ($queue->status === 'open')
                                    <form action="{{ route('agent.planning.queues.status', $queue) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="paused">
                                        <button type="submit" class="btn btn-secondary btn-sm">Mettre en pause</button>
                                    </form>
                                @elseif ($queue->status === 'paused')
                                    <form action="{{ route('agent.planning.queues.status', $queue) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="open">
                                        <button type="submit" class="btn btn-primary btn-sm">Rouvrir</button>
                                    </form>
                                @else
                                    <span class="muted small">Aucune action disponible</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
