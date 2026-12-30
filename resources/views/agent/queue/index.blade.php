@extends('layouts.agent')

@section('title', 'File en direct — Espace Agent AYWA')
@section('header_title', 'File en direct')

@section('content')
<header class="panel-head agent-page-head">
    <div>
        <h1>File en direct</h1>
        <p>Service : <strong>{{ $queue->service?->name ?? 'Service' }}</strong></p>
    </div>
    <form method="POST" action="{{ route('queue.call-next', ['queue' => $queue->id]) }}">
        @csrf
        <button type="submit" class="btn btn-primary btn-sm">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#phone-call"></use></svg>
            Appeler le suivant
        </button>
    </form>
</header>

<div class="agent-work-grid">
    <section class="card agent-work-card">
        <header class="agent-work-head">
            <h2>État de la file</h2>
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
