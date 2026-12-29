@extends('layouts.host')

@section('title', 'Ticket sur place — Espace Hôte AYWA')

@section('content')
<section class="section host-ticket-form-page">
    <div class="container-narrow">
        <header class="ticket-form-intro">
            <span class="eyebrow">Accueil et orientation</span>
            <h1 class="display-sm">Prendre un ticket sur place</h1>
            <p class="muted">Enregistrez un usager présent au guichet et choisissez son canal d’alerte.</p>
        </header>

        @if ($errors->any())
            <div class="ticket-form-errors" role="alert">
                <strong>Erreur lors de l’enregistrement :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card ticket-form-card">
            <form action="{{ route('host.tickets.store') }}" method="POST" class="stack">
                @csrf

                <div class="field">
                    <label class="field-label" for="service_id">Service demandé par l’usager</label>
                    <select class="select" name="service_id" id="service_id" required @disabled($services->isEmpty())>
                        <option value="">Sélectionnez un service ouvert</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected(old('service_id') === $service->id)>
                                {{ $service->establishment?->name }} — {{ $service->name }} ({{ $service->prefix }})
                            </option>
                        @endforeach
                    </select>
                    @if ($services->isEmpty())
                        <p class="ticket-form-empty" role="status">Aucun service de votre organisation n’est ouvert aujourd’hui.</p>
                    @endif
                </div>

                <fieldset class="ticket-channel-fieldset">
                    <legend class="field-label">Canal d’alerte demandé <span class="muted">(facultatif)</span></legend>
                    <div class="channel-options">
                        @foreach ($channels as $channel)
                            <label class="ticket-channel-option">
                                <input type="radio" name="channel" value="{{ $channel->value }}" {{ old('channel', 'none') === $channel->value ? 'checked' : '' }} onchange="toggleHostDestination(this.value)">
                                <span>{{ $channel->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div id="hostDestinationContainer" class="field" @if (old('channel', 'none') === 'none') hidden @endif>
                    <label class="field-label" for="destination">Coordonnées de l’usager</label>
                    <input class="input" type="text" name="destination" id="destination" value="{{ old('destination') }}" placeholder="Ex. +221 77 000 00 00 ou usager@example.sn">
                </div>

                <button type="submit" class="btn btn-primary btn-block" @disabled($services->isEmpty())>
                    <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#ticket-plus"></use></svg>
                    Enregistrer le ticket sur place
                </button>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function toggleHostDestination(channelValue) {
        const container = document.getElementById('hostDestinationContainer');
        const input = document.getElementById('destination');
        container.hidden = channelValue === 'none';
        if (channelValue === 'none') {
            input.value = '';
        } else {
            input.placeholder = channelValue === 'email' ? 'Ex. usager@example.sn' : 'Ex. +221 77 000 00 00';
        }
    }
</script>
@endpush
@endsection
