<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
@extends('layouts.agent')

@section('title', 'Établissements — Espace Agent AYWA')
@section('header_title', 'Établissements')

@section('content')
<div class="aywa-page-head">
    <div>
        <h1 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; margin: 0 0 4px 0;">
            Établissements de l'organisation
        </h1>
        <p style="color: var(--text-muted); margin: 0; font-size: 0.92rem;">
            Agences, cliniques et sites régionaux rattachés à votre organisation.
        </p>
    </div>
    <a href="{{ route('agent.establishments.create') }}" class="btn btn-primary btn-sm">
        <i class="ri-add-line mr-1"></i> Nouvel établissement
    </a>
</div>

<div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); overflow: hidden;">
    @if($establishments->isEmpty())
        <div style="padding: 40px; text-align: center; color: var(--text-muted);">
            <p>Aucun établissement enregistré pour le moment.</p>
            <a href="{{ route('agent.establishments.create') }}" class="btn btn-primary btn-sm">Créer le premier établissement</a>
        </div>
    @else
        <div class="table-wrap" style="border: 0; border-radius: 0; box-shadow: none;">
        <table style="width: 100%; border-collapse: collapse; font-size: 0.92rem;">
            <thead>
                <tr style="background: var(--slate-50); border-bottom: 1px solid var(--border-subtle); text-align: left;">
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600;">Nom</th>
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600;">Ville / Adresse</th>
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600;">Services</th>
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600;">Personnel</th>
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($establishments as $est)
                    <tr style="border-bottom: 1px solid var(--border-subtle);">
                        <td style="padding: 14px 20px; font-weight: 600; color: var(--text-main);">
                            {{ $est->name }}
                        </td>
                        <td style="padding: 14px 20px; color: var(--text-muted);">
                            {{ $est->city ?: 'Dakar' }} {{ $est->address ? '— ' . $est->address : '' }}
                        </td>
                        <td style="padding: 14px 20px;">
                            <span class="badge" style="background: var(--slate-100); padding: 3px 8px; border-radius: 6px;">{{ $est->services_count }} services</span>
                        </td>
                        <td style="padding: 14px 20px;">
                            <span class="badge" style="background: var(--slate-100); padding: 3px 8px; border-radius: 6px;">{{ $est->users_count }} agents/hôtes</span>
                        </td>
                        <td style="padding: 14px 20px; text-align: right;">
                            <a href="{{ route('agent.establishments.edit', $est) }}" class="btn btn-secondary btn-sm" style="padding: 4px 10px;">
                                Modifier
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>
@endsection
