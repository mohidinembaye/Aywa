<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Formulaire d'ajout d'un nouvel Agent pour l'organisation -->

@extends('layouts.agent')

@section('title', 'Ajouter un Agent — Espace Agent AYWA')
@section('header_title', 'Ajouter un Agent')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('agent.agents.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
            &larr; Retour aux agents
        </a>
        <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; margin: 8px 0 0 0;">
            Créer un compte Agent
        </h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
            Cet utilisateur aura les privilèges d'agent au sein de votre organisation (gestion des services, files et hôtes).
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error" style="margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 28px;">
        <form action="{{ route('agent.agents.store') }}" method="POST">
            @csrf

            <!-- Nom de l'agent -->
            <div style="margin-bottom: 18px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Nom complet *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ex: Awa Ndiaye" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <!-- Email de l'agent -->
            <div style="margin-bottom: 18px;">
                <label for="email" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Adresse email *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="agent@votre-domaine.sn" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <!-- Mot de passe -->
            <div style="margin-bottom: 18px;">
                <label for="password" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Mot de passe initial *</label>
                <input type="password" id="password" name="password" required minlength="8" placeholder="Au moins 8 caractères" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <!-- Établissement (optionnel pour l'agent, sinon global org) -->
            <div style="margin-bottom: 24px;">
                <label for="establishment_id" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Établissement rattaché (Optionnel)</label>
                <select id="establishment_id" name="establishment_id" class="select" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); background: white;">
                    <option value="">-- Aucun établissement (Portée organisation globale) --</option>
                    @foreach($establishments as $establishment)
                        <option value="{{ $establishment->id }}" {{ old('establishment_id') == $establishment->id ? 'selected' : '' }}>
                            {{ $establishment->name }} ({{ $establishment->city ?? 'Local' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-weight: 600;">
                Créer le compte Agent
            </button>
        </form>
    </div>
</div>
@endsection
