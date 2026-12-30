@extends('admin.layout')

@section('admin_title', 'Audit — Journal de traçabilité applicative')

@section('admin_content')
<!-- FILTRES DE RECHERCHE -->
<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <form method="GET" action="{{ route('admin.audit') }}" class="aywa-grid-audit">
        <div>
            <label for="audit-action-select" style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 0.35rem;">Action</label>
            <select id="audit-action-select" name="action" class="select" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.375rem; font-size: 1rem; background: #ffffff;">
                <option value="">Toutes les actions</option>
                @foreach (['ticket.created', 'ticket.called', 'ticket.serving', 'ticket.served', 'ticket.absent', 'ticket.cancelled', 'ticket.checked_in', 'ticket.expired', 'queue.opened', 'queue.paused', 'queue.closed'] as $act)
                    <option value="{{ $act }}" @selected($filters['action'] === $act)>{{ $act }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 0.35rem;">Organisation</label>
            <select name="organization_id" class="select" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.375rem; font-size: 1rem; background: #ffffff;">
                <option value="">Toutes les organisations</option>
                @foreach($organizations as $org)
                    <option value="{{ $org->id }}" {{ $filters['organization_id'] === $org->id ? 'selected' : '' }}>
                        {{ $org->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 0.35rem;">Date</label>
            <input type="date" name="date" value="{{ $filters['date'] }}"
                   style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.375rem; font-size: 1rem;">
        </div>

        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" style="width: 100%; background: #0f172a; color: #ffffff; padding: 0.55rem; border: none; border-radius: 0.375rem; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                Filtrer
            </button>
            <a href="{{ route('admin.audit') }}" style="padding: 0.55rem 0.75rem; background: #f1f5f9; color: #475569; border-radius: 0.375rem; text-decoration: none; font-size: 0.85rem; display: flex; align-items: center; justify-content: center;">
                <i class="ri-refresh-line"></i>
            </a>
        </div>
    </form>
</div>

<!-- TABLEAU D'AUDIT -->
<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 2rem;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.85rem;">
            <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; font-size: 0.75rem; text-transform: uppercase;">
                <tr>
                    <th style="padding: 0.85rem 1rem;">Horodatage</th>
                    <th style="padding: 0.85rem 1rem;">Action</th>
                    <th style="padding: 0.85rem 1rem;">Entité</th>
                    <th style="padding: 0.85rem 1rem;">Utilisateur</th>
                    <th style="padding: 0.85rem 1rem;">Organisation</th>
                    <th style="padding: 0.85rem 1rem;">Données</th>
                    <th style="padding: 0.85rem 1rem;">Origine IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 0.85rem 1rem; color: #64748b; white-space: nowrap;">
                        {{ $log->created_at?->format('d/m/Y H:i:s') }}
                    </td>
                    <td style="padding: 0.85rem 1rem;">
                        <span style="font-weight: 700; color: #0f172a; background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 0.25rem;">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td style="padding: 0.85rem 1rem; color: #475569;">
                        {{ $log->entity_type }} #{{ substr($log->entity_id, 0, 8) }}
                    </td>
                    <td style="padding: 0.85rem 1rem; color: #334155;">
                        @if($log->user)
                            <strong>{{ $log->user->name ?? $log->user->email }}</strong>
                        @else
                            <span style="color: #94a3b8; font-style: italic;">Anonyme</span>
                        @endif
                    </td>
                    <td style="padding: 0.85rem 1rem; color: #1e40af; font-weight: 600;">
                        {{ $log->organization?->name ?? '—' }}
                    </td>
                    <td style="padding: 0.85rem 1rem; font-family: monospace; font-size: 0.75rem; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        @if(!empty($log->new_values))
                            {{ json_encode($log->new_values) }}
                        @else
                            <span style="color: #cbd5e1;">—</span>
                        @endif
                    </td>
                    <td style="padding: 0.85rem 1rem; color: #64748b; font-family: monospace; font-size: 0.75rem;">
                        {{ $log->ip_address ?? '127.0.0.1' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 3rem 1rem; text-align: center; color: #94a3b8;">
                        Aucun enregistrement d'audit trouvé pour ces critères.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
    <div style="padding: 1rem; background: #f8fafc; border-top: 1px solid #e2e8f0;">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection
