@extends('layouts.app')

@section('title', 'AYWA — Suivi Ticket ' . $ticket->number)

@section('content')
<div class="container" style="max-width: 640px; margin: 3rem auto; padding: 0 1rem;">
    <div style="background: var(--white); border-radius: var(--r-xl); box-shadow: var(--sh-md); border: 1px solid var(--border-subtle); padding: 2rem; text-align: center;">
        
        {{-- En-tête : Établissement & Service --}}
        @if($organization || $establishment || $service)
            <div style="margin-bottom: 1.5rem;">
                <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary); text-transform: uppercase;">
                    {{ $organization->name ?? 'AYWA' }}
                </span>
                <p style="font-size: 1rem; color: var(--slate-600); margin: 0.25rem 0 0;">
                    {{ $establishment->name ?? '' }}{{ ($establishment && $service) ? ' — ' : '' }}{{ $service->name ?? '' }}
                </p>
            </div>
        @endif

        {{-- Numéro & Code de suivi --}}
        <div style="margin-bottom: 1.5rem;">
            <span style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Votre numéro</span>
            <div id="ticket-number" style="font-size: 3.5rem; font-weight: 800; font-family: var(--font-display); line-height: 1.1; color: var(--text-main);">
                {{ $ticket->number }}
            </div>
            <div style="margin-top: 0.5rem; font-size: 0.85rem; color: var(--slate-500); font-family: var(--font-mono);">
                Code : <span id="tracking-code">{{ $ticket->tracking_code }}</span>
            </div>
        </div>

        {{-- Badge de Statut --}}
        <div style="margin-bottom: 1.5rem;">
            <span id="ticket-status-badge" class="badge" style="padding: 6px 16px; border-radius: var(--r-full); font-weight: 700; font-size: 0.9rem; background: var(--primary-light); color: var(--primary);">
                {{ $positionData['status_label'] ?? ucfirst($ticket->status->value) }}
            </span>
        </div>

        {{-- Alerte claire : Tour du ticket ou rappel --}}
        <div id="ticket-alert" style="{{ empty($positionData['alert_message']) ? 'display: none;' : '' }} margin-bottom: 1.5rem; padding: 1rem; border-radius: var(--r-md); background: #FFF8E6; border-left: 4px solid var(--amber); color: #78350F; font-weight: 600; text-align: left;">
            <span id="ticket-alert-text">{{ $positionData['alert_message'] ?? '' }}</span>
        </div>

        {{-- Métriques : Position, usagers devant, temps estimé --}}
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; padding: 1.25rem; background: var(--slate-50); border-radius: var(--r-lg); border: 1px solid var(--border-subtle);">
            <div>
                <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;">Position</span>
                <div id="ticket-position" style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900); margin-top: 0.25rem;">
                    {{ $positionData['position'] ?? '—' }}
                </div>
            </div>
            <div style="border-left: 1px solid var(--border-subtle); border-right: 1px solid var(--border-subtle);">
                <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;">Devant vous</span>
                <div id="ticket-waiting-ahead" style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900); margin-top: 0.25rem;">
                    {{ $positionData['waiting_ahead_count'] ?? 0 }}
                </div>
            </div>
            <div>
                <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;">Attente estimée</span>
                <div id="ticket-estimated-wait" style="font-size: 1.5rem; font-weight: 800; color: var(--primary); margin-top: 0.25rem;">
                    {{ $positionData['estimated_wait_minutes'] ?? 0 }} min
                </div>
            </div>
        </div>

        <div style="margin-top: 1.5rem; font-size: 0.8rem; color: var(--text-muted);">
            <span id="sync-status">Mise à jour automatique active</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const trackingCode = @json($ticket->tracking_code);
    const queueId = @json($ticket->queue_id);
    const positionUrl = '/api/v1/tickets/' + encodeURIComponent(trackingCode) + '/position';
    const terminalStatuses = ['served', 'absent', 'cancelled', 'expired'];
    let pollTimer = null;

    function applyUpdate(data) {
        if (!data) return;

        if (data.status_label) {
            const badge = document.getElementById('ticket-status-badge');
            if (badge) badge.textContent = data.status_label;
        }

        const posEl = document.getElementById('ticket-position');
        if (posEl) posEl.textContent = data.position !== null && data.position !== undefined ? data.position : '—';

        const waitAheadEl = document.getElementById('ticket-waiting-ahead');
        if (waitAheadEl && data.waiting_ahead_count !== undefined) waitAheadEl.textContent = data.waiting_ahead_count;

        const waitTimeEl = document.getElementById('ticket-estimated-wait');
        if (waitTimeEl && data.estimated_wait_minutes !== undefined) waitTimeEl.textContent = data.estimated_wait_minutes + ' min';

        const alertBox = document.getElementById('ticket-alert');
        const alertText = document.getElementById('ticket-alert-text');
        if (alertBox && alertText) {
            if (data.alert_message) {
                alertText.textContent = data.alert_message;
                alertBox.style.display = 'block';
            } else {
                alertBox.style.display = 'none';
            }
        }

        if (data.status && terminalStatuses.includes(data.status)) {
            if (pollTimer) clearInterval(pollTimer);
            const syncEl = document.getElementById('sync-status');
            if (syncEl) syncEl.textContent = 'Ticket clôturé';
        }
    }

    // 1. Polling Fallback (toutes les 5 secondes vers l'endpoint public position)
    async function pollPosition() {
        try {
            const res = await fetch(positionUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const body = await res.json();
            if (body.data) applyUpdate(body.data);
        } catch (e) {
            // mode silencieux
        }
    }
    pollTimer = setInterval(pollPosition, 5000);

    // 2. Temps Réel via Laravel Echo / Reverb (si configuré côté client)
    if (typeof window.Echo !== 'undefined') {
        const handleEvent = () => pollPosition();

        window.Echo.channel('tickets.' + trackingCode)
            .listen('TicketCalled', handleEvent)
            .listen('TicketServing', handleEvent)
            .listen('TicketServed', handleEvent)
            .listen('TicketAbsent', handleEvent)
            .listen('TicketCancelled', handleEvent);

        window.Echo.channel('queues.' + queueId)
            .listen('TicketCalled', handleEvent);
    }
})();
</script>
@endpush
