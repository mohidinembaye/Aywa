<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Formulaire de création d'un compte Hôte rattaché à un établissement de l'organisation -->

@extends('layouts.agent')

@section('title', 'Ajouter un Hôte — Espace Agent AYWA')
@section('header_title', 'Ajouter un Hôte')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('agent.hosts.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
            &larr; Retour à la liste des hôtes
        </a>
        <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; margin: 8px 0 0 0;">
            Créer un compte Hôte
        </h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
            L'hôte aura un accès restreint à son établissement : consultation de l'état de la file et validation de la présence (pointage).
        </p>
    </div>

    <!-- Affichage des erreurs de validation éventuelles -->
    @if ($errors->any())
        <div class="alert alert-error" style="margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: clamp(16px, 4vw, 28px);">
        <form action="{{ route('agent.hosts.store') }}" method="POST">
            @csrf

            <!-- Nom complet de l'hôte -->
            <div style="margin-bottom: 18px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Nom complet de l'hôte *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ex: Modou Fall" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <!-- Email professionnel -->
            <div style="margin-bottom: 18px;">
                <label for="email" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Adresse email *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="hote@votre-domaine.sn" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <!-- Mot de passe provisoire -->
            <div style="margin-bottom: 18px;">
                <label for="password" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Mot de passe initial *</label>
                <input type="password" id="password" name="password" required minlength="8" placeholder="Au moins 8 caractères" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <!-- Établissement d'affectation (isolé à l'organisation) -->
            <div style="margin-bottom: 24px;">
                <label for="establishment_id" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Établissement d'affectation *</label>
                <select id="establishment_id" name="establishment_id" class="select" required style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); background: white;">
                    <option value="">-- Sélectionnez un établissement --</option>
                    @foreach($establishments as $establishment)
                        <option value="{{ $establishment->id }}" {{ old('establishment_id') == $establishment->id ? 'selected' : '' }}>
                            {{ $establishment->name }} ({{ $establishment->city ?? 'Local' }})
                        </option>
                    @endforeach
                </select>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
                    L'hôte ne verra que les files et tickets liés à cet établissement.
                </p>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-weight: 600;">
                Créer le compte Hôte
            </button>
        </form>
    </div>
</div>
@endsection
