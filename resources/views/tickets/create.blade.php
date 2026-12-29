@extends('layouts.app')

@section('title', 'AYWA — Prendre un ticket')

@section('content')
<section class="section ticket-form-page">
    <div class="container-narrow">
        <header class="ticket-form-intro">
            <span class="eyebrow">Sans création de compte</span>
            <h1 class="display-sm">Prendre un ticket</h1>
            <p class="muted">Sélectionnez votre service et recevez immédiatement votre numéro et votre code de suivi.</p>
        </header>

        @if ($errors->any())
            <div class="ticket-form-errors" role="alert">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card ticket-form-card">
            <form action="{{ route('tickets.store') }}" method="POST" class="stack">
                @csrf
                <input type="hidden" name="source" value="online">

                <div class="field">
                    <label class="field-label" for="service_id">Service demandé</label>
                    <select class="select" name="service_id" id="service_id" required @disabled($services->isEmpty())>
                        <option value="">Sélectionnez un service ouvert</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected(old('service_id', $selectedService?->id) === $service->id)>
                                {{ $service->establishment?->name }} — {{ $service->name }} ({{ $service->prefix }})
                            </option>
                        @endforeach
                    </select>
                    @if ($services->isEmpty())
                        <p class="ticket-form-empty" role="status">
                            Aucun service n’est ouvert pour le moment.
                            <a href="{{ route('catalog.index') }}">Consulter le catalogue</a>
                        </p>
                    @endif
                </div>

                <fieldset class="ticket-channel-fieldset">
                    <legend class="field-label">Canal d’alerte <span class="muted">(facultatif)</span></legend>
                    <div class="channel-options">
                        @foreach ($channels as $channel)
                            <label class="ticket-channel-option">
                                <input type="radio" name="channel" value="{{ $channel->value }}" {{ old('channel', 'none') === $channel->value ? 'checked' : '' }} onchange="toggleDestinationInput(this.value)">
                                <span>{{ $channel->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div id="destinationContainer" class="field" @if (old('channel', 'none') === 'none') hidden @endif>
                    <label class="field-label" for="destination">Coordonnées pour l’alerte</label>
                    <input class="input" type="text" name="destination" id="destination" value="{{ old('destination') }}" placeholder="Ex. usager@example.sn ou +221770000000">
                    <small class="hint">
                        Contact minimal : utilisé uniquement pour les notifications de votre ticket.
                    </small>
                </div>

                <button type="submit" class="btn btn-primary btn-block" @disabled($services->isEmpty())>
                    <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#ticket-check"></use></svg>
                    Valider et obtenir mon ticket
                </button>
            </form>
        </div>

        <div class="ticket-form-back">
            <a href="{{ route('catalog.index') }}">
                <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#arrow-left"></use></svg>
                Retour au catalogue des établissements
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function toggleDestinationInput(channelValue) {
        const container = document.getElementById('destinationContainer');
        const input = document.getElementById('destination');
        if (channelValue === 'none') {
            container.hidden = true;
            input.value = '';
        } else {
            container.hidden = false;
            if (channelValue === 'email') {
                input.placeholder = 'Ex: usager@example.sn';
            } else {
                input.placeholder = 'Ex: +221 77 000 00 00';
            }
        }
    }
</script>
@endpush
@endsection
