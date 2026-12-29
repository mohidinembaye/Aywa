<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
@extends('layouts.agent')

@section('title', 'Nouvel établissement — Espace Agent AYWA')
@section('header_title', 'Nouvel établissement')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('agent.establishments.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
            &larr; Retour aux établissements
        </a>
        <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; margin: 8px 0 0 0;">
            Ajouter un établissement
        </h1>
    </div>

    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: clamp(16px, 4vw, 28px);">
        <form action="{{ route('agent.establishments.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 18px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Nom de l'établissement *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);" placeholder="Ex: Agence Dakar Plateau">
            </div>

            <div style="margin-bottom: 18px;">
                <label for="city" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Ville</label>
                <input type="text" id="city" name="city" value="{{ old('city', 'Dakar') }}" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <div style="margin-bottom: 18px;">
                <label for="address" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Adresse complète</label>
                <input type="text" id="address" name="address" value="{{ old('address') }}" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);" placeholder="Rue, quartier, repère">
            </div>

            <div class="aywa-grid-2" style="margin-bottom: 24px;">
                <div>
                    <label for="phone" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Téléphone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);" placeholder="+221 33 000 00 00">
                </div>
                <div>
                    <label for="email" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">E-mail de contact</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);" placeholder="agence@organisation.sn">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                Enregistrer l'établissement
            </button>
        </form>
    </div>
</div>
@endsection
