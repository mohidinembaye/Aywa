@extends('layouts.app')

@section('title', "Votre tour est passé · Ticket {$ticket->number}")

@section('content')
<div class="state-scene lost" style="padding:var(--sp-12) 0; min-height: 70vh; display: flex; align-items: center; justify-content: center;">
    <div class="card p-8 text-center" style="max-width: 540px; width: 100%; border-radius: var(--radius-2xl); box-shadow: var(--shadow-xl); border: 2px solid #E2E8F0; background: #ffffff;">
        <div class="state-icon lost mb-4" style="width: 72px; height: 72px; border-radius: 50%; background: #F1F5F9; color: #94A3B8; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v4M12 16h.01"/>
            </svg>
        </div>

        <h1 class="display-md mb-2" style="font-size: 2rem; font-weight: 800; color: #1E293B;">Votre tour est passé</h1>
        <div class="state-num" id="lostNum" style="font-size: 4rem; font-weight: 900; color: #94A3B8; text-decoration: line-through; line-height: 1;">
            {{ $ticket->number }}
        </div>
        
        <p class="lead mb-6" style="color: #475569; font-size: 1.05rem; margin-top: 1rem;">
            Le délai d'attente pour le ticket <strong>{{ $ticket->number }}</strong> est écoulé sans présentation au guichet. Votre ticket a été marqué comme <strong>{{ ($ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status) === 'absent' ? 'absent' : 'expiré' }}</strong>.
        </p>

        <div class="card p-4 text-left mb-6" style="background: #FEF9C3; border: 1px solid #FDE047; border-radius: 12px; margin-bottom: 24px;">
            <p class="font-bold small mb-1" style="color: #854D0E; font-weight: 700; font-size: 0.9rem;">Règle de la file AYWA :</p>
            <p class="small muted" style="color: #713F12; font-size: 0.85rem; margin: 0;">
                Afin de ne pas bloquer les autres usagers, la file a continué son cours. Pour être servi, vous devez prendre un nouveau ticket qui rejoindra la fin de la file.
            </p>
        </div>

        <div class="cluster" style="display: flex; justify-content: center; gap: 12px;">
            <a href="{{ route('tickets.create') }}" class="btn btn-primary" style="background: #0F172A; color: #FFFFFF; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600;">
                Prendre un nouveau ticket
            </a>
            <a href="{{ url('/') }}" class="btn btn-outline" style="border: 1px solid #CBD5E1; color: #334155; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600;">
                Retour à l'accueil
            </a>
        </div>
    </div>
</div>
@endsection
