@extends(match(true) {
    auth()->check() && auth()->user()->isHost() => 'layouts.host',
    auth()->check() && auth()->user()->isAgent() => 'layouts.agent',
    auth()->check() && auth()->user()->isAdmin() => 'layouts.admin',
    default => 'layouts.app',
})
@section('header_title', 'Pointage QR')

@section('title', 'Pointage des présences — AYWA')

@section('content')
<section class="section checkin-page">
    <div class="container-narrow">
        <header class="ticket-form-intro">
            <span class="eyebrow">Accueil et orientation</span>
            <h1 class="display-sm">Pointage et scan de présence</h1>
            <p class="muted">Scannez le QR code de l’usager ou saisissez son code de suivi pour confirmer son arrivée.</p>
        </header>

        @foreach (['success' => 'success', 'info' => 'info', 'error' => 'danger'] as $messageType => $statusClass)
            @if (session($messageType))
                <div class="agent-flash {{ $statusClass }}" role="status">{{ session($messageType) }}</div>
            @endif
        @endforeach

        <div class="card checkin-card">
            <form method="POST" action="{{ route('tickets.checkin.process') }}" class="stack">
                @csrf
                <div class="field">
                    <label class="field-label" for="token">Code de suivi ou jeton QR</label>
                    <input class="input mono @error('token') is-invalid @enderror" type="text" id="token" name="token" value="{{ old('token') }}" required autofocus autocomplete="off" placeholder="Ex. AYWA-A42-X7P ou jeton hexadécimal">
                    @error('token')
                        <p class="error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#scan-line"></use></svg>
                    Enregistrer l’arrivée physique
                </button>
            </form>

            @if (session('scanned_ticket'))
                @php $scannedTicket = session('scanned_ticket'); @endphp
                <section class="checkin-recent" aria-label="Dernier ticket pointé">
                    <span class="eyebrow">Dernier ticket pointé</span>
                    <div class="checkin-recent-ticket">
                        <div>
                            <strong>{{ $scannedTicket->number }}</strong>
                            <span class="mono small">{{ $scannedTicket->tracking_code }}</span>
                        </div>
                        <span class="badge badge-success">{{ $scannedTicket->status instanceof \App\Enums\TicketStatus ? $scannedTicket->status->label() : ($scannedTicket->status instanceof \BackedEnum ? $scannedTicket->status->value : $scannedTicket->status) }}</span>
                    </div>
                </section>
            @endif
        </div>
    </div>
</section>
@endsection
