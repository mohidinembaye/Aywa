@extends('layouts.app')

@section('title', 'AYWA — Espace Hôte : Prise de ticket sur place')

@section('content')
<section class="section" style="padding-top: 3rem; min-height: 80vh;">
    <div class="container" style="max-width: 680px; margin: 0 auto;">
        
        <div class="text-center mb-4">
            <span class="eyebrow" style="color:var(--secondary); font-weight:700; text-transform:uppercase; letter-spacing:0.05em;">Accueil & Orientation</span>
            <h1 class="display-sm" style="font-size: 2rem; margin-top: 0.5rem; margin-bottom: 0.5rem;">Prendre un ticket sur place</h1>
            <p class="muted" style="color:var(--text-muted);">
                Espace Hôte d'accueil — Enregistrement d'un usager présent au guichet.
            </p>
        </div>

        @if($errors->any())
            <div style="background: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 1rem; border-radius: var(--r-md); margin-bottom: 1.5rem;">
                <strong style="display:block; margin-bottom:0.25rem;"><i class="ri-error-warning-line"></i> Erreur lors de l'enregistrement :</strong>
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="background: var(--white); border: 1px solid var(--border-subtle); border-radius: var(--r-lg); padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
            <form action="{{ route('host.tickets.store') }}" method="POST">
                @csrf

                <!-- Sélection du Service (filtré sur l'organisation de l'hôte) -->
                <div style="margin-bottom: 1.5rem;">
                    <label for="service_id" style="display:block; font-weight: 600; margin-bottom: 0.5rem; color:var(--text-main);">
                        Service demandé par l'usager <span style="color:var(--primary);">*</span>
                    </label>
                    <select name="service_id" id="service_id" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--slate-300); border-radius: var(--r-md); font-family: var(--font-body); font-size: 1rem; background: var(--slate-50);" required>
                        <option value="">-- Sélectionner le service --</option>
                        @foreach($services as $srv)
                            <option value="{{ $srv->id }}" {{ old('service_id') === $srv->id ? 'selected' : '' }}>
                                {{ $srv->establishment?->name }} — {{ $srv->name }} (File {{ $srv->prefix }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Canal d'alerte au choix de l'usager -->
                <div style="margin-bottom: 1.5rem;">
                    <label style="display:block; font-weight: 600; margin-bottom: 0.5rem; color:var(--text-main);">
                        Canal d'alerte demandé par l'usager <span style="font-weight: normal; color:var(--text-muted); font-size: 0.85rem;">(Optionnel)</span>
                    </label>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
                        @foreach($channels as $channel)
                            <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; border: 1px solid var(--slate-200); border-radius: var(--r-md); cursor: pointer; background: var(--slate-50);">
                                <input type="radio" name="channel" value="{{ $channel->value }}" {{ old('channel', 'none') === $channel->value ? 'checked' : '' }} onchange="toggleHostDestination(this.value)">
                                <span style="font-size: 0.9rem; text-transform: capitalize;">{{ $channel->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Coordonnées optionnelles -->
                <div id="hostDestinationContainer" style="margin-bottom: 1.5rem; display: {{ old('channel', 'none') !== 'none' ? 'block' : 'none' }};">
                    <label for="destination" style="display:block; font-weight: 600; margin-bottom: 0.5rem; color:var(--text-main);">
                        Numéro de téléphone ou Email de l'usager <span style="color:var(--primary);">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="destination" 
                        id="destination" 
                        value="{{ old('destination') }}" 
                        placeholder="Ex: +221 77 000 00 00 ou email@client.sn"
                        style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--slate-300); border-radius: var(--r-md); font-family: var(--font-body); font-size: 1rem;"
                    >
                </div>

                <!-- Bouton Création -->
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 1.05rem; font-weight: 600; border-radius: var(--r-md); display: flex; align-items: center; justify-content: center; gap: 0.5rem; background: var(--secondary); border-color: var(--secondary);">
                    <i class="ri-user-received-2-line"></i> Imprimer / Enregistrer le ticket sur place
                </button>
            </form>
        </div>

    </div>
</section>

@push('scripts')
<script>
    function toggleHostDestination(val) {
        const c = document.getElementById('hostDestinationContainer');
        const input = document.getElementById('destination');
        if (val === 'none') {
            c.style.display = 'none';
            input.value = '';
        } else {
            c.style.display = 'block';
            input.placeholder = val === 'email' ? 'Ex: usager@example.sn' : 'Ex: +221 77 000 00 00';
        }
    }
</script>
@endpush
@endsection
