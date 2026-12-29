@extends('admin.layout')

@section('admin_title', 'Activité — Flux des événements en temps réel')

@section('admin_content')
<!-- BARRE DE FILTRES -->
<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.25rem; margin-bottom: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Filtrer les événements</h3>
            <p style="margin: 0.25rem 0 0 0; color: #64748b; font-size: 0.85rem;">Affichage des 50 dernières actions tracées</p>
        </div>

        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="{{ route('admin.activity') }}"
               style="padding: 0.4rem 0.85rem; border-radius: 0.35rem; font-size: 0.8rem; font-weight: 600; text-decoration: none; {{ empty($selectedAction) ? 'background: #0f172a; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                Toutes
            </a>
            <a href="{{ route('admin.activity', ['action' => 'ticket.created']) }}"
               style="padding: 0.4rem 0.85rem; border-radius: 0.35rem; font-size: 0.8rem; font-weight: 600; text-decoration: none; {{ $selectedAction === 'ticket.created' ? 'background: #0f172a; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                Créations
            </a>
            <a href="{{ route('admin.activity', ['action' => 'ticket.called']) }}"
               style="padding: 0.4rem 0.85rem; border-radius: 0.35rem; font-size: 0.8rem; font-weight: 600; text-decoration: none; {{ $selectedAction === 'ticket.called' ? 'background: #0f172a; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                Appels
            </a>
            <a href="{{ route('admin.activity', ['action' => 'ticket.served']) }}"
               style="padding: 0.4rem 0.85rem; border-radius: 0.35rem; font-size: 0.8rem; font-weight: 600; text-decoration: none; {{ $selectedAction === 'ticket.served' ? 'background: #0f172a; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                Servis
            </a>
            <a href="{{ route('admin.activity', ['action' => 'ticket.absent']) }}"
               style="padding: 0.4rem 0.85rem; border-radius: 0.35rem; font-size: 0.8rem; font-weight: 600; text-decoration: none; {{ $selectedAction === 'ticket.absent' ? 'background: #0f172a; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                Absents
            </a>
            <a href="{{ route('admin.activity', ['action' => 'ticket.checked_in']) }}"
               style="padding: 0.4rem 0.85rem; border-radius: 0.35rem; font-size: 0.8rem; font-weight: 600; text-decoration: none; {{ $selectedAction === 'ticket.checked_in' ? 'background: #0f172a; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                Check-in QR
            </a>
        </div>
    </div>
</div>

<!-- FLUX D'ACTIVITÉ -->
<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        @forelse($activities as $activity)
        <div style="display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 1rem; padding: 1rem; border-radius: 0.5rem; background: #f8fafc; border: 1px solid #f1f5f9;">
            <div style="display: flex; align-items: flex-start; gap: 1rem; min-width: 0; flex: 1 1 220px;">
                <!-- ICÔNE PAR ACTION -->
                <div style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
                    @if(str_contains($activity->action, 'created')) background: #eff6ff; color: #2563eb;
                    @elseif(str_contains($activity->action, 'called')) background: #fff7ed; color: #f97316;
                    @elseif(str_contains($activity->action, 'serving')) background: #faf5ff; color: #a855f7;
                    @elseif(str_contains($activity->action, 'served')) background: #ecfdf5; color: #10b981;
                    @elseif(str_contains($activity->action, 'absent') || str_contains($activity->action, 'cancelled')) background: #fef2f2; color: #ef4444;
                    @else background: #f1f5f9; color: #475569; @endif">
                    @if(str_contains($activity->action, 'created')) <i class="ri-add-circle-line" style="font-size: 1.25rem;"></i>
                    @elseif(str_contains($activity->action, 'called')) <i class="ri-volume-up-line" style="font-size: 1.25rem;"></i>
                    @elseif(str_contains($activity->action, 'serving')) <i class="ri-loader-2-line" style="font-size: 1.25rem;"></i>
                    @elseif(str_contains($activity->action, 'served')) <i class="ri-check-line" style="font-size: 1.25rem;"></i>
                    @elseif(str_contains($activity->action, 'absent')) <i class="ri-user-unfollow-line" style="font-size: 1.25rem;"></i>
                    @elseif(str_contains($activity->action, 'cancelled')) <i class="ri-close-circle-line" style="font-size: 1.25rem;"></i>
                    @else <i class="ri-qr-scan-2-line" style="font-size: 1.25rem;"></i> @endif
                </div>

                <div style="min-width: 0; flex: 1 1 220px;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                        <span style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">
                            {{ $activity->action }}
                        </span>
                        <span style="padding: 0.15rem 0.5rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #e2e8f0; color: #334155;">
                            {{ $activity->entity_type }} #{{ substr($activity->entity_id, 0, 8) }}
                        </span>
                        @if($activity->organization)
                        <span style="padding: 0.15rem 0.5rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #eff6ff; color: #1e40af;">
                            {{ $activity->organization->name }}
                        </span>
                        @endif
                    </div>

                    <div style="margin-top: 0.35rem; color: #64748b; font-size: 0.85rem;">
                        Acteur :
                        @if($activity->user)
                            <strong style="color: #334155;">{{ $activity->user->name ?? $activity->user->email }}</strong> ({{ $activity->user->role?->value ?? 'agent' }})
                        @else
                            <em style="color: #94a3b8;">Usager autonome (anonyme)</em>
                        @endif
                    </div>

                    @if(!empty($activity->new_values))
                    <div style="margin-top: 0.5rem; font-family: monospace; font-size: 0.78rem; background: #ffffff; padding: 0.4rem 0.6rem; border-radius: 0.35rem; border: 1px solid #e2e8f0; color: #334155; overflow-wrap: anywhere; word-break: break-word;">
                        @foreach($activity->new_values as $k => $v)
                            <span style="color: #64748b;">{{ $k }}:</span> <strong>{{ is_scalar($v) ? $v : json_encode($v) }}</strong>{{ !$loop->last ? ' | ' : '' }}
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- HORODATAGE -->
            <div style="text-align: right; flex-shrink: 0;">
                <div style="font-size: 0.85rem; font-weight: 600; color: #334155;">{{ $activity->created_at?->format('H:i:s') }}</div>
                <div style="font-size: 0.75rem; color: #94a3b8;">{{ $activity->created_at?->format('d/m/Y') }}</div>
            </div>
        </div>
        @empty
        <div style="text-align: center; padding: 3rem 1rem; color: #94a3b8;">
            <i class="ri-history-line" style="font-size: 2.5rem; display: block; margin-bottom: 0.5rem; color: #cbd5e1;"></i>
            Aucun événement d'activité enregistré pour le moment.
        </div>
        @endforelse
    </div>
</div>
@endsection
