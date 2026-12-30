@extends('layouts.app')

@section('title', "C'est votre tour ! · Ticket {$ticket->number}")

@section('content')
<div class="state-scene called" style="padding:var(--sp-12) 0; min-height: 70vh; display: flex; align-items: center; justify-content: center;">
    <div class="card p-8 text-center" style="max-width: 540px; width: 100%; border-radius: var(--radius-2xl); box-shadow: var(--shadow-xl); border: 2px solid var(--sun-400); background: #ffffff;">
        <div class="state-icon called mb-4" style="width: 72px; height: 72px; border-radius: 50%; background: #FEF3C7; color: #D97706; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
        </div>

        <h1 class="display-md mb-2" style="font-size: 2rem; font-weight: 800; color: #1E293B;">C'est votre tour !</h1>
        <div class="state-num" id="calledNum" style="font-size: 4rem; font-weight: 900; color: #D97706; letter-spacing: -2px; line-height: 1;">
            {{ $ticket->number }}
        </div>
        <p class="muted font-mono mb-4" style="color: #64748B; font-size: 0.9rem;">Code de suivi : {{ $ticket->tracking_code }}</p>
        
        <p id="calledService" class="lead mb-6" style="color: #475569; font-size: 1.05rem;">
            Présentez-vous immédiatement à l'accueil ou au guichet pour faire valider votre présence.
        </p>

        <!-- Compte à rebours dynamique -->
        <div class="countdown p-3 rounded-xl mb-6" id="calledCountdown" style="background: #FEF9C3; border: 1px solid #FDE047; display: inline-flex; align-items: center; gap: 8px; justify-content: center; font-weight: 700; color: #854D0E;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 6v6l4 2"/>
            </svg>
            <span id="countdownText">
                {{ $timeoutMinutes }}:00 pour vous présenter
            </span>
        </div>

        @if($presenceConfirmed)
            <div class="badge badge-sage mb-6" style="background: #D1FAE5; color: #065F46; font-size: 0.95rem; padding: 10px 20px; border-radius: 9999px; font-weight: 700; display: inline-block;">
                <i class="ri-checkbox-circle-line mr-2"></i> Présence confirmée sur site par l'accueil
            </div>
        @endif

        <div class="cluster" style="display: flex; justify-content: center; gap: 12px; margin-top: 16px;">
            <form method="POST" action="{{ route('tickets.presence.cancel', $ticket->tracking_code) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler votre ticket ? Vous perdrez définitivement votre tour.');">
                @csrf
                <button type="submit" class="btn btn-outline" style="color: #DC2626; border: 1.5px solid #FCA5A5; padding: 12px 24px; border-radius: 12px; font-weight: 600; cursor: pointer;">
                    Je ne peux pas venir (Annuler mon tour)
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('countdownText');
    if (!el) return;
    let remaining = {{ (int) ($timeoutMinutes * 60) }};

    function render() {
        const mins = Math.floor(remaining / 60);
        const secs = remaining % 60;
        el.textContent = mins + ':' + String(secs).padStart(2, '0') + ' pour vous présenter';
    }

    render();
    const timer = setInterval(function () {
        if (remaining <= 0) {
            clearInterval(timer);
            return;
        }
        remaining -= 1;
        render();
    }, 1000);
});
</script>
@endpush
