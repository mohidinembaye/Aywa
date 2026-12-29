@extends('layouts.app')

@section('title', 'AYWA — Suivre mon ticket ' . $ticket->number)

@section('content')
<section class="section" style="padding-top: 3rem; min-height: 80vh;">
    <div class="container" style="max-width: 600px; margin: 0 auto;">

        @if(session('success'))
            <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 1rem; border-radius: var(--r-md); margin-bottom: 1.5rem; display:flex; align-items:center; gap:0.5rem;">
                <i class="ri-checkbox-circle-line" style="font-size: 1.25rem;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div style="background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E40AF; padding: 1rem; border-radius: var(--r-md); margin-bottom: 1.5rem; display:flex; align-items:center; gap:0.5rem;">
                <i class="ri-information-line" style="font-size: 1.25rem;"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Carte Ticket Principale -->
        <article style="background: var(--white); border: 1px solid var(--border-subtle); border-radius: var(--r-lg); overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
            
            <!-- Bandeau Haut -->
            <div style="background: var(--slate-900); color: var(--white); padding: 1.5rem; text-align: center;">
                <span style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--slate-400);">Votre Ticket de Passage</span>
                <div style="font-family: var(--font-mono); font-size: 4rem; font-weight: 700; color: var(--primary); line-height: 1; margin: 0.75rem 0;">
                    {{ $ticket->number }}
                </div>
                <div style="font-size: 0.95rem; color: var(--slate-300);">
                    {{ $ticket->queue?->service?->establishment?->name }} — {{ $ticket->queue?->service?->name }}
                </div>
            </div>

            <!-- Détails Ticket -->
            <div style="padding: 1.5rem;">
                
                <!-- Statut & Source -->
                <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid var(--slate-100);">
                    <span style="color: var(--text-muted); font-size: 0.9rem;">Statut actuel</span>
                    <div>
                        @if($ticket->status->value === 'waiting')
                            <span style="background: #FEF3C7; color: #92400E; font-weight: 600; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.85rem;">
                                En attente
                            </span>
                        @elseif($ticket->status->value === 'cancelled')
                            <span style="background: #FEE2E2; color: #991B1B; font-weight: 600; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.85rem;">
                                Annulé
                            </span>
                        @else
                            <span style="background: var(--slate-100); color: var(--slate-700); font-weight: 600; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.85rem;">
                                {{ ucfirst($ticket->status->value) }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Code de suivi unique -->
                <div style="padding: 1rem 0; border-bottom: 1px solid var(--slate-100);">
                    <span style="display: block; color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.25rem;">Code de suivi unique</span>
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; background: var(--slate-50); padding: 0.75rem 1rem; border-radius: var(--r-md); border: 1px dashed var(--slate-300);">
                        <code style="font-family: var(--font-mono); font-size: 1.15rem; font-weight: 700; color: var(--slate-800); letter-spacing: 0.05em;">
                            {{ $ticket->tracking_code }}
                        </code>
                        <span style="font-size: 0.8rem; color: var(--text-muted);">Conservez ce code</span>
                    </div>
                </div>

                <!-- Date et heure d'enregistrement -->
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; padding: 0.75rem 0; border-bottom: 1px solid var(--slate-100); font-size: 0.9rem;">
                    <span style="color: var(--text-muted);">Enregistré le</span>
                    <span style="font-weight: 500; color: var(--text-main);">
                        {{ $ticket->joined_at ? $ticket->joined_at->format('d/m/Y à H:i') : now()->format('d/m/Y à H:i') }}
                    </span>
                </div>

                <!-- Source du ticket -->
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; padding: 0.75rem 0; border-bottom: 1px solid var(--slate-100); font-size: 0.9rem;">
                    <span style="color: var(--text-muted);">Mode d'obtention</span>
                    <span style="font-weight: 500; color: var(--text-main);">
                        {{ $ticket->source->value === 'onsite' ? 'Sur place (Accueil / Hôte)' : 'En ligne (Usager à distance)' }}
                    </span>
                </div>

                <!-- Canal d'alerte -->
                @if($ticket->notificationPreference && $ticket->notificationPreference->channel->value !== 'none')
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; padding: 0.75rem 0; border-bottom: 1px solid var(--slate-100); font-size: 0.9rem;">
                        <span style="color: var(--text-muted);">Canal d'alerte choisi</span>
                        <span style="font-weight: 500; color: var(--text-main); text-transform: capitalize; overflow-wrap: anywhere;">
                            {{ $ticket->notificationPreference->channel->label() }} ({{ $ticket->notificationPreference->destination }})
                        </span>
                    </div>
                @endif

                <!-- Section Annulation par l'usager -->
                @if($ticket->status->value === 'waiting')
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--slate-200); text-align: center;">
                        <form action="{{ route('tickets.cancel', ['tracking_code' => $ticket->tracking_code]) }}" method="POST" onsubmit="return confirm('Êtes-vous certain de vouloir annuler votre ticket ? Cette action est irréversible.');">
                            @csrf
                            <input type="hidden" name="reason" value="Annulation volontaire par l'usager via son code de suivi">
                            <button type="submit" class="btn btn-secondary btn-sm" style="color: #DC2626; border-color: #FCA5A5; background: #FEF2F2; width: 100%;">
                                <i class="ri-close-circle-line"></i> Annuler mon ticket
                            </button>
                        </form>
                    </div>
                @endif

            </div>
        </article>

        <!-- Lien de partage -->
        <div class="text-center mt-4">
            <a href="{{ route('tickets.create') }}" class="btn btn-outline btn-sm">
                <i class="ri-add-line"></i> Prendre un autre ticket
            </a>
        </div>

    </div>
</section>
@endsection
