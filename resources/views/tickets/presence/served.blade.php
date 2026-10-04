@extends('layouts.app')

@section('title', "Vous avez été servi · Ticket {$ticket->number}")

@section('content')
<div class="state-scene served" style="padding:var(--sp-12) 0; min-height: 70vh; display: flex; align-items: center; justify-content: center;">
    <div class="card p-8 text-center" style="max-width: 540px; width: 100%; border-radius: var(--radius-2xl); box-shadow: var(--shadow-xl); border: 2px solid #A7F3D0; background: #ffffff;">
        <div class="state-icon served mb-4" style="width: 72px; height: 72px; border-radius: 50%; background: #D1FAE5; color: #059669; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M20 6L9 17l-5-5"/>
            </svg>
        </div>

        <h1 class="display-md mb-2" style="font-size: 2rem; font-weight: 800; color: #1E293B;">Vous avez été servi</h1>
        <div class="state-num" id="servedNum" style="font-size: 4rem; font-weight: 900; color: #059669; letter-spacing: -2px; line-height: 1;">
            {{ $ticket->number }}
        </div>
        
        <p class="lead mb-6" style="color: #475569; font-size: 1.05rem; margin-top: 1rem;">
            Le traitement de votre demande au guichet pour le ticket <strong>{{ $ticket->number }}</strong> est maintenant terminé. Merci d'avoir utilisé AYWA. À bientôt !
        </p>

        <div class="cluster" style="display: flex; justify-content: center; gap: 12px; margin-top: 24px;">
            <a href="{{ url('/') }}" class="btn btn-primary" style="background: #059669; color: #FFFFFF; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600;">
                Retour à l'accueil
            </a>
            <a href="{{ url('/catalog') }}" class="btn btn-outline" style="border: 1px solid #CBD5E1; color: #334155; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600;">
                Autre ticket
            </a>
        </div>
    </div>
</div>
@endsection
