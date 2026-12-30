@extends('layouts.agent')

@section('title', 'Guichet & Tickets — Espace Agent AYWA')
@section('header_title', 'Guichet & Tickets')

@section('content')
<header class="panel-head agent-page-head">
    <div>
        <h1>Guichet & tickets</h1>
        <p>File active : <strong>{{ $queue?->service?->name ?? ($queue?->name ?? 'File principale') }}</strong></p>
    </div>
    <div class="cluster">
        @if ($queues->count() > 1)
            <form method="GET" action="{{ route('agent.tickets.index') }}">
                <label class="u-sr-only" for="agent-queue-select">Choisir une file</label>
                <select id="agent-queue-select" name="queue_id" class="select" onchange="this.form.submit()">
                    @foreach ($queues as $q)
                        <option value="{{ $q->id }}" @selected($queue && $queue->id === $q->id)>
                            {{ $q->service?->establishment?->name ? $q->service->establishment->name . ' — ' : '' }}{{ $q->service?->name ?? $q->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
        <a href="{{ route('tickets.checkin.scan') }}" class="btn btn-secondary btn-sm">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#qr-code"></use></svg>
            Pointage QR
        </a>
        <a href="{{ route('agent.statistics') }}" class="btn btn-secondary btn-sm">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#chart-column"></use></svg>
            Statistiques
        </a>
        @if ($queue)
            <form method="POST" action="{{ route('agent.tickets.call-next') }}">
                @csrf
                <input type="hidden" name="queue_id" value="{{ $queue->id }}">
                <button type="submit" class="btn btn-primary btn-sm">
                    <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#phone-call"></use></svg>
                    Appeler le suivant
                </button>
            </form>
        @endif
    </div>
</header>

@foreach (['success' => 'success', 'warning' => 'warn', 'info' => 'info'] as $messageType => $statusClass)
    @if (session($messageType))
        <div class="agent-flash {{ $statusClass }}" role="status">{{ session($messageType) }}</div>
    @endif
@endforeach

<div class="agent-work-grid">
    <section class="card agent-work-card">
        <header class="agent-work-head">
            <h2>En cours de service</h2>
            <span class="badge badge-info">{{ $servingCount }}</span>
        </header>
        @if ($servingTickets->isEmpty())
            <p class="agent-work-empty">Aucun ticket en cours de prise en charge.</p>
        @else
            <div class="agent-ticket-list">
                @foreach ($servingTickets as $servingTicket)
                    <article class="agent-ticket-item">
                        <div class="agent-ticket-main">
                            <strong class="agent-ticket-number">{{ $servingTicket->number }}</strong>
                            <span class="mono small">{{ $servingTicket->tracking_code }}</span>
                            <span class="muted tiny">Démarré à {{ $servingTicket->serving_at?->format('H:i') ?? '—' }}</span>
                        </div>
                        <a href="{{ route('agent.tickets.show', $servingTicket->id) }}" class="btn btn-secondary btn-sm">Gérer</a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="card agent-work-card">
        <header class="agent-work-head">
            <h2>Tickets appelés</h2>
            <span class="badge badge-warn">{{ $calledCount }}</span>
        </header>
        @if ($calledTickets->isEmpty())
            <p class="agent-work-empty">Aucun ticket appelé en attente de présentation.</p>
        @else
            <div class="agent-ticket-list">
                @foreach ($calledTickets as $calledTicket)
                    <article class="agent-ticket-item">
                        <div class="agent-ticket-main">
                            <strong class="agent-ticket-number">{{ $calledTicket->number }}</strong>
                            <span class="mono small">{{ $calledTicket->tracking_code }}</span>
                            <span class="muted tiny">Appelé à {{ $calledTicket->called_at?->format('H:i') ?? '—' }}</span>
                            @if ($calledTicket->presence_confirmed_at)
                                <span class="badge badge-success">Présent sur site</span>
                            @else
                                <span class="badge">En attente de pointage</span>
                            @endif
                        </div>
                        <a href="{{ route('agent.tickets.show', $calledTicket->id) }}" class="btn btn-primary btn-sm">Traiter</a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="card agent-work-card">
        <header class="agent-work-head">
            <h2>Activité récente</h2>
        </header>
        @if ($tickets->isEmpty())
            <p class="agent-work-empty">Aucun historique récent.</p>
        @else
            <div class="agent-ticket-list">
                @foreach ($tickets as $ticketItem)
                    @php
                        $statusValue = $ticketItem->status instanceof \BackedEnum ? $ticketItem->status->value : (string) $ticketItem->status;
                        $statusLabel = $ticketItem->status instanceof \App\Enums\TicketStatus ? $ticketItem->status->label() : $statusValue;
                        $statusBadge = match ($statusValue) {
                            'served' => 'badge-success',
                            'absent' => 'badge-danger',
                            'serving' => 'badge-info',
                            default => 'badge-warn',
                        };
                    @endphp
                    <article class="agent-ticket-item">
                        <div class="agent-ticket-main">
                            <strong class="agent-ticket-number">{{ $ticketItem->number }}</strong>
                            <span class="mono small">{{ $ticketItem->tracking_code }}</span>
                        </div>
                        <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
