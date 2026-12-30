<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
@extends('layouts.agent')

@section('title', 'Nouveau service — Espace Agent AYWA')
@section('header_title', 'Nouveau service')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('agent.services.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
            &larr; Retour aux services
        </a>
        <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; margin: 8px 0 0 0;">
            Ajouter un guichet ou service
        </h1>
    </div>

    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: clamp(16px, 4vw, 28px);">
        <form action="{{ route('agent.services.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 18px;">
                <label for="establishment_id" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Établissement de rattachement *</label>
                <select id="establishment_id" name="establishment_id" class="select" required style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                    <option value="">Sélectionnez un établissement...</option>
                    @foreach($establishments as $est)
                        <option value="{{ $est->id }}" {{ old('establishment_id') == $est->id ? 'selected' : '' }}>
                            {{ $est->name }} ({{ $est->city }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 18px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Nom du service *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);" placeholder="Ex: Caisse, Conseiller, Consultation">
            </div>

            <div class="aywa-grid-2" style="margin-bottom: 18px;">
                <div>
                    <label for="prefix" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Préfixe Ticket *</label>
                    <input type="text" id="prefix" name="prefix" value="{{ old('prefix') }}" required maxlength="5" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); text-transform: uppercase;" placeholder="Ex: C">
                    <small style="color: var(--text-muted); font-size: 0.78rem;">Lettre débutant les numéros de ticket (ex: C42)</small>
                </div>
                <div>
                    <label for="default_duration_minutes" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Durée moyenne (min) *</label>
                    <input type="number" id="default_duration_minutes" name="default_duration_minutes" value="{{ old('default_duration_minutes', 15) }}" required min="1" max="240" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label for="description" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Description des prestations</label>
                <textarea id="description" name="description" rows="3" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);" placeholder="Opérations prises en charge par ce guichet...">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                Créer le service
            </button>
        </form>
    </div>
</div>
@endsection
