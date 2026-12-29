@extends('admin.layout')

@section('admin_title', 'Paramètres — Politiques de sécurité et audit I11')

@section('admin_content')
<div class="aywa-grid-settings">
    <!-- EN-TÊTES DE SÉCURITÉ HTTP -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 36px; height: 36px; border-radius: 0.5rem; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center;">
                <i class="ri-shield-keyhole-line" style="font-size: 1.25rem;"></i>
            </div>
            <div>
                <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">En-têtes de sécurité HTTP</h3>
                <span style="font-size: 0.75rem; color: #10b981; font-weight: 600;">Middleware SecurityHeaders actif</span>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.85rem;">
            @foreach($settings['security_headers'] as $header => $value)
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.35rem 0.75rem; padding: 0.5rem 0.75rem; background: #f8fafc; border-radius: 0.375rem; border: 1px solid #f1f5f9;">
                <code style="color: #0f172a; font-weight: 600; overflow-wrap: anywhere;">{{ $header }}</code>
                <span style="color: #64748b; font-family: monospace; font-size: 0.78rem; overflow-wrap: anywhere;">{{ $value }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <!-- CORRÉLATION DES REQUÊTES -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 36px; height: 36px; border-radius: 0.5rem; background: #f0fdf4; color: #16a34a; display: flex; align-items: center; justify-content: center;">
                <i class="ri-fingerprint-line" style="font-size: 1.25rem;"></i>
            </div>
            <div>
                <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Corrélation Request ID</h3>
                <span style="font-size: 0.75rem; color: #10b981; font-weight: 600;">Middleware RequestId actif</span>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.85rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.35rem 0.75rem; padding: 0.5rem 0.75rem; background: #f8fafc; border-radius: 0.375rem;">
                <span style="color: #475569;">En-tête supporté</span>
                <code style="color: #0f172a; font-weight: 600; overflow-wrap: anywhere;">{{ $settings['request_id']['en_tete'] }}</code>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.35rem 0.75rem; padding: 0.5rem 0.75rem; background: #f8fafc; border-radius: 0.375rem;">
                <span style="color: #475569;">Format d'identifiant</span>
                <span style="color: #334155; font-weight: 600; overflow-wrap: anywhere;">{{ $settings['request_id']['format'] }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.35rem 0.75rem; padding: 0.5rem 0.75rem; background: #f8fafc; border-radius: 0.375rem;">
                <span style="color: #475569;">Statut</span>
                <span style="color: #16a34a; font-weight: 700;">{{ $settings['request_id']['statut'] }}</span>
            </div>
        </div>
    </div>

    <!-- LIMITATION DE DÉBIT (THROTTLING) -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 36px; height: 36px; border-radius: 0.5rem; background: #fff7ed; color: #ea580c; display: flex; align-items: center; justify-content: center;">
                <i class="ri-speed-up-line" style="font-size: 1.25rem;"></i>
            </div>
            <div>
                <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Limitation de création (Rate Limit)</h3>
                <span style="font-size: 0.75rem; color: #ea580c; font-weight: 600;">Anti-abus et déni de service</span>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.85rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.35rem 0.75rem; padding: 0.5rem 0.75rem; background: #f8fafc; border-radius: 0.375rem;">
                <span style="color: #475569;">Seuil de déclenchement</span>
                <strong style="color: #0f172a; overflow-wrap: anywhere;">{{ $settings['throttling']['limite'] }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.35rem 0.75rem; padding: 0.5rem 0.75rem; background: #f8fafc; border-radius: 0.375rem;">
                <span style="color: #475569;">Code HTTP en cas d'excès</span>
                <code style="color: #dc2626; font-weight: 700; overflow-wrap: anywhere;">{{ $settings['throttling']['statut_http'] }}</code>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.35rem 0.75rem; padding: 0.5rem 0.75rem; background: #f8fafc; border-radius: 0.375rem;">
                <span style="color: #475569;">En-tête de délai</span>
                <span style="color: #334155; font-family: monospace; overflow-wrap: anywhere;">{{ $settings['throttling']['en_tete_attente'] }}</span>
            </div>
        </div>
    </div>

    <!-- TRAÇABILITÉ AUDIT -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 36px; height: 36px; border-radius: 0.5rem; background: #faf5ff; color: #9333ea; display: flex; align-items: center; justify-content: center;">
                <i class="ri-history-line" style="font-size: 1.25rem;"></i>
            </div>
            <div>
                <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Audit applicatif (7 événements)</h3>
                <span style="font-size: 0.75rem; color: #9333ea; font-weight: 600;">AuditSubscriber actif</span>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.8rem;">
            @foreach($settings['audit']['evenements_ecoutes'] as $event => $desc)
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.35rem 0.75rem; padding: 0.35rem 0.6rem; background: #f8fafc; border-radius: 0.25rem;">
                <code style="color: #6b21a8; font-weight: 600; overflow-wrap: anywhere;">{{ $event }}</code>
                <span style="color: #475569; overflow-wrap: anywhere;">{{ $desc }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
