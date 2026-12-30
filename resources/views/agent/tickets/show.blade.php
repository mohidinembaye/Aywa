@extends('layouts.agent')

@section('title', "Ticket {$ticket->number} — Espace Agent AYWA")
@section('header_title', "Détail ticket {$ticket->number}")

@section('content')
@php
    $statusValue = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;
    $statusLabel = $ticket->status instanceof \App\Enums\TicketStatus ? $ticket->status->label() : $statusValue;
    $sourceLabel = $ticket->source instanceof \App\Enums\TicketSource ? $ticket->source->label() : (string) $ticket->source;
    $statusBadge = match ($statusValue) {
        'serving' => 'badge-info',
        'called' => 'badge-warn',
        'served' => 'badge-success',
        'absent' => 'badge-danger',
        default => '',
    };
@endphp

<a href="{{ route('agent.tickets.index', ['queue_id' => $ticket->queue_id]) }}" class="agent-back-link">
    <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#arrow-left"></use></svg>
    Retour au guichet
</a>

@if (session('success'))
    <div class="agent-flash success" role="status">{{ session('success') }}</div>
@endif

<section class="card agent-ticket-detail-card">
    <header class="agent-ticket-detail-head">
        <div>
            <span class="eyebrow">Guichet d’accueil</span>
            <h1 class="agent-ticket-detail-number">{{ $ticket->number }}</h1>
            <p class="mono muted">Code de suivi : {{ $ticket->tracking_code }}</p>
        </div>
        <span class="badge {{ $statusBadge }}">Statut : {{ $statusLabel }}</span>
    </header>

    <dl class="agent-ticket-meta">
        <div>
            <dt>Origine</dt>
            <dd>{{ $sourceLabel }}</dd>
        </div>
        <div>
            <dt>Arrivée sur site</dt>
            <dd class="{{ $ticket->checked_in_at ? 'is-confirmed' : '' }}">{{ $ticket->checked_in_at?->format('H:i:s') ?? 'Non pointé' }}</dd>
        </div>
        <div>
            <dt>Appelé à</dt>
            <dd>{{ $ticket->called_at?->format('H:i:s') ?? '—' }}</dd>
        </div>
        <div>
            <dt>Présence confirmée</dt>
            <dd class="{{ $ticket->presence_confirmed_at ? 'is-confirmed' : '' }}">{{ $ticket->presence_confirmed_at?->format('H:i:s') ?? '—' }}</dd>
        </div>
    </dl>

    <section class="agent-ticket-actions">
        <h2>Actions autorisées au guichet</h2>
        @if ($statusValue === 'called')
            <div class="agent-ticket-action-row">
                <form method="POST" action="{{ route('agent.tickets.start', $ticket->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        Démarrer la prise en charge
                    </button>
                </form>
                <form method="POST" action="{{ route('agent.tickets.absent', $ticket->id) }}" onsubmit="return confirm('Marquer cet usager absent ? Son tour sera définitivement perdu.');">
                    @csrf
                    <button type="submit" class="btn btn-danger">Marquer absent</button>
                </form>
            </div>
        @elseif ($statusValue === 'serving')
            <form method="POST" action="{{ route('agent.tickets.complete', $ticket->id) }}">
                @csrf
                <button type="submit" class="btn btn-success btn-block">Terminer le service</button>
            </form>
        @else
            <p class="muted small">Ce ticket est dans un état final ({{ $statusLabel }}). Aucune action supplémentaire n’est requise.</p>
        @endif
    </section>
</section>

<section class="card agent-ticket-history-card">
    <header class="card-head">
        <h2>Traçabilité et historique du ticket</h2>
    </header>
    @if ($ticket->histories->isEmpty())
        <p class="muted small">Aucun historique disponible.</p>
    @else
        <ol class="agent-ticket-history">
            @foreach ($ticket->histories as $history)
                <li>
                    <div>
                        <strong>{{ $history->from_status ?? 'Création' }} → {{ $history->to_status }}</strong>
                        @if ($history->reason)
                            <span class="muted small">{{ $history->reason }}</span>
                        @endif
                    </div>
                    <time class="mono tiny muted" datetime="{{ $history->created_at->toIso8601String() }}">{{ $history->created_at->format('d/m/Y H:i:s') }}</time>
                </li>
            @endforeach
        </ol>
    @endif
</section>
@endsection
