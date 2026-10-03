@extends('layouts.app')

@section('title', 'AYWA — Prendre un ticket')

@section('content')
<section class="section" style="padding-top: 3rem; min-height: 80vh;">
    <div class="container" style="max-width: 640px; margin: 0 auto;">
        
        <div class="text-center mb-4">
            <span class="eyebrow" style="color:var(--primary); font-weight:700; text-transform:uppercase; letter-spacing:0.05em;">Sans création de compte</span>
            <h1 class="display-sm" style="font-size: 2rem; margin-top: 0.5rem; margin-bottom: 0.5rem;">Prendre un ticket</h1>
            <p class="muted" style="color:var(--text-muted);">Sélectionnez votre service et recevez immédiatement votre numéro et votre code de suivi.</p>
        </div>

        @if($errors->any())
            <div style="background: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 1rem; border-radius: var(--r-md); margin-bottom: 1.5rem;">
                <strong style="display:block; margin-bottom:0.25rem;"><i class="ri-error-warning-line"></i> Veuillez corriger les erreurs suivantes :</strong>
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="background: var(--white); border: 1px solid var(--border-subtle); border-radius: var(--r-lg); padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf
                <input type="hidden" name="source" value="online">

                <!-- Choix du Service -->
                <div style="margin-bottom: 1.5rem;">
                    <label for="service_id" style="display:block; font-weight: 600; margin-bottom: 0.5rem; color:var(--text-main);">
                        Service demandé <span style="color:var(--primary);">*</span>
                    </label>
                    <select name="service_id" id="service_id" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--slate-300); border-radius: var(--r-md); font-family: var(--font-body); font-size: 1rem; background: var(--slate-50);" required>
                        <option value="">-- Sélectionnez un service --</option>
                        @foreach($services as $srv)
                            <option value="{{ $srv->id }}" {{ (old('service_id', $selectedService?->id) === $srv->id) ? 'selected' : '' }}>
                                {{ $srv->establishment?->name }} — {{ $srv->name }} (Préfixe {{ $srv->prefix }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Canal d'alerte facultatif -->
                <div style="margin-bottom: 1.5rem;">
                    <label style="display:block; font-weight: 600; margin-bottom: 0.5rem; color:var(--text-main);">
                        Canal d'alerte <span style="font-weight: normal; color:var(--text-muted); font-size: 0.85rem;">(Facultatif)</span>
                    </label>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
                        @foreach($channels as $channel)
                            <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; border: 1px solid var(--slate-200); border-radius: var(--r-md); cursor: pointer; background: var(--slate-50);">
                                <input type="radio" name="channel" value="{{ $channel->value }}" {{ old('channel', 'none') === $channel->value ? 'checked' : '' }} onchange="toggleDestinationInput(this.value)">
                                <span style="font-size: 0.9rem; text-transform: capitalize;">{{ $channel->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Coordonnées destination -->
                <div id="destinationContainer" style="margin-bottom: 1.5rem; display: {{ old('channel', 'none') !== 'none' ? 'block' : 'none' }};">
                    <label for="destination" style="display:block; font-weight: 600; margin-bottom: 0.5rem; color:var(--text-main);">
                        Coordonnées pour l'alerte <span style="color:var(--primary);">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="destination" 
                        id="destination" 
                        value="{{ old('destination') }}" 
                        placeholder="Ex: usager@example.sn ou +221770000000"
                        style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--slate-300); border-radius: var(--r-md); font-family: var(--font-body); font-size: 1rem;"
                    >
                    <small style="display:block; margin-top:0.25rem; color:var(--text-muted);">
                        Contact minimal : utilisé uniquement pour les notifications de votre ticket.
                    </small>
                </div>

                <!-- Soumission -->
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 1.05rem; font-weight: 600; border-radius: var(--r-md); display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                    <i class="ri-ticket-2-line"></i> Valider et obtenir mon ticket
                </button>
            </form>
        </div>

        <div class="text-center mt-4">
            <a href="{{ url('/catalog') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
                <i class="ri-arrow-left-line"></i> Retour au catalogue des établissements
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
            container.style.display = 'none';
            input.value = '';
        } else {
            container.style.display = 'block';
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
