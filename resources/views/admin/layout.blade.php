@extends('layouts.app')

@section('title', 'Administration — AYWA')

@section('content')
<div class="admin-wrapper" style="background-color: #f8fafc; min-height: calc(100vh - 140px); padding-bottom: 4rem;">
    <!-- EN-TÊTE D'ADMINISTRATION -->
    <div class="admin-header" style="background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 1.5rem 0;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                        <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background-color: #10b981;"></span>
                        <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Espace Administration</span>
                    </div>
                    <h1 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0;">@yield('admin_title', 'Tableau de bord')</h1>
                </div>

                <!-- NAVIGATION ADMIN -->
                <nav style="display: flex; align-items: center; gap: 0.5rem; background: #f1f5f9; padding: 0.35rem; border-radius: 0.75rem;">
                    <a href="{{ route('admin.dashboard') }}"
                       style="display: flex; align-items: center; gap: 0.35rem; padding: 0.45rem 0.9rem; border-radius: 0.5rem; font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s; {{ request()->routeIs('admin.dashboard') ? 'background: #1e293b; color: #ffffff;' : 'color: #475569;' }}">
                        <i class="ri-dashboard-line"></i> Vue globale
                    </a>
                    <a href="{{ route('admin.activity') }}"
                       style="display: flex; align-items: center; gap: 0.35rem; padding: 0.45rem 0.9rem; border-radius: 0.5rem; font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s; {{ request()->routeIs('admin.activity') ? 'background: #1e293b; color: #ffffff;' : 'color: #475569;' }}">
                        <i class="ri-pulse-line"></i> Activité
                    </a>
                    <a href="{{ route('admin.audit') }}"
                       style="display: flex; align-items: center; gap: 0.35rem; padding: 0.45rem 0.9rem; border-radius: 0.5rem; font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s; {{ request()->routeIs('admin.audit') ? 'background: #1e293b; color: #ffffff;' : 'color: #475569;' }}">
                        <i class="ri-file-list-3-line"></i> Audit
                    </a>
                    <a href="{{ route('admin.settings') }}"
                       style="display: flex; align-items: center; gap: 0.35rem; padding: 0.45rem 0.9rem; border-radius: 0.5rem; font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s; {{ request()->routeIs('admin.settings') ? 'background: #1e293b; color: #ffffff;' : 'color: #475569;' }}">
                        <i class="ri-settings-4-line"></i> Paramètres
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <!-- CONTENU SPÉCIFIQUE ADMIN -->
    <div class="container" style="max-width: 1200px; margin: 2rem auto 0; padding: 0 1.5rem;">
        @yield('admin_content')
    </div>
</div>
@endsection
