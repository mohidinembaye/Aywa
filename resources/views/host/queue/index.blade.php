@extends('layouts.host')

@section('title', 'État de la file — Espace Hôte AYWA')
@section('header_title', 'État de la file')

@section('content')
<header class="panel-head agent-page-head">
    <div>
        <h1>État de la file</h1>
        <p>Service : <strong>{{ $queue->service?->name ?? 'Service' }}</strong></p>
    </div>
    <span class="badge badge-info">Lecture seule : aucune action n'est disponible pour l'hôte.</span>
</header>

<div class="agent-work-grid">
    <section class="card agent-work-card">
        <header class="agent-work-head">
            <h2>Indicateurs en direct</h2>
        </header>
        <dl class="agent-ticket-meta">
            <div>
                <dt>Tickets en attente</dt>
                <dd>{{ $snapshot->waitingCount }}</dd>
            </div>
            <div>
                <dt>Ticket appelé</dt>
                <dd>{{ $snapshot->currentlyCalledNumber ?? 'Aucun' }}</dd>
            </div>
            <div>
                <dt>Ticket en cours</dt>
                <dd>{{ $snapshot->currentlyServingNumber ?? 'Aucun' }}</dd>
            </div>
        </dl>
    </section>

    <section class="card agent-work-card">
        <header class="agent-work-head">
            <h2>Prochains tickets</h2>
            <span class="badge badge-info">{{ count($nextTickets) }}</span>
        </header>
        @if (empty($nextTickets))
            <p class="agent-work-empty">Aucun ticket dans la file.</p>
        @else
            <div class="agent-ticket-list">
                @foreach ($nextTickets as $ticketNumber)
                    <article class="agent-ticket-item">
                        <div class="agent-ticket-main">
                            <strong class="agent-ticket-number">{{ $ticketNumber }}</strong>
                        </div>
                        <span class="badge badge-warn">En attente</span>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
