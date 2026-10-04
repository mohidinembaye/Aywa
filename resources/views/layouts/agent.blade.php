<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Layout de l'Espace Agent avec bandeau d'identification et menu dynamique via MenuRegistry -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Agent — AYWA')</title>
    
    <!-- Polices AYWA -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icônes RemixIcon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">
    
    <!-- Feuille de styles centrale AYWA -->
    <link rel="stylesheet" href="{{ asset('css/aywa.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .app-shell { display: flex; min-height: 100vh; background: var(--bg-base); }
        .sidebar { width: 260px; background: var(--slate-900); color: white; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-header { padding: 24px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .sidebar-nav { padding: 16px 12px; flex: 1; display: flex; flex-direction: column; gap: 4px; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 14px; border-radius: var(--r-sm); color: var(--slate-300); text-decoration: none; font-size: 0.92rem; font-weight: 500; transition: all 0.2s; }
        .nav-item:hover { background: rgba(255,255,255,0.06); color: white; }
        .nav-item.active { background: var(--primary); color: white; }
        .nav-item i { font-size: 1.2rem; }
        .main-wrapper { flex: 1; display: flex; flex-direction: column; overflow-x: hidden; }
        .agent-banner { background: white; border-bottom: 1px solid var(--border-subtle); padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        .agent-identity { display: flex; align-items: center; gap: 16px; }
        .agent-avatar { width: 44px; height: 44px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; }
        .agent-meta h3 { margin: 0; font-size: 1.05rem; font-weight: 700; color: var(--text-main); }
        .agent-badges { display: flex; align-items: center; gap: 8px; margin-top: 4px; font-size: 0.85rem; color: var(--text-muted); }
        .badge-role { background: #EEF2FF; color: #4F46E5; padding: 2px 8px; border-radius: 12px; font-weight: 600; font-size: 0.75rem; }
        .badge-org { background: #ECFDF5; color: #059669; padding: 2px 8px; border-radius: 12px; font-weight: 600; font-size: 0.75rem; }
        .badge-est { background: #FFFBEB; color: #D97706; padding: 2px 8px; border-radius: 12px; font-weight: 600; font-size: 0.75rem; }
        .content-area { padding: 32px; flex: 1; }
        .alert { padding: 14px 18px; border-radius: var(--r-sm); margin-bottom: 24px; font-size: 0.95rem; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
        .alert-error { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }
    </style>
</head>
<body>
    <div class="app-shell">
        <!-- SIDEBAR DE NAVIGATION AGENT -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ url('/') }}" class="brand" style="color: white; text-decoration: none;">
                    <div class="brand-mark">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                            <path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                            <circle cx="12" cy="8" r="2" fill="#FF6B5B"/>
                        </svg>
                    </div>
                    <div class="brand-name">aywa<span class="brand-period">.</span></div>
                </a>
            </div>

            <!-- MENU DYNAMIQUE RÉCUPÉRÉ DU MENUREGISTRY -->
            <nav class="sidebar-nav">
                @php
                    $menuItems = app(\App\Support\MenuRegistry::class)->get('agent');
                @endphp

                @foreach($menuItems as $item)
                    @php
                        $targetUrl = $item['url'] ?? (!empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route']) ? route($item['route']) : '#');
                        $isActive = request()->is(trim(parse_url($targetUrl, PHP_URL_PATH) ?? '', '/') . '*');
                    @endphp
                    <a href="{{ $targetUrl }}" class="nav-item {{ $isActive ? 'active' : '' }}">
                        <i class="{{ $item['icon'] ?? 'ri-checkbox-blank-circle-line' }}"></i>
                        <span>{{ $item['label'] ?? '' }}</span>
                    </a>
                @endforeach
            </nav>

            <!-- BOUTON DE DÉCONNEXION EN BAS DE SIDEBAR -->
            <div style="padding: 16px; border-top: 1px solid rgba(255,255,255,0.08);">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-item" style="width: 100%; background: transparent; border: none; cursor: pointer; color: var(--rose);">
                        <i class="ri-logout-box-r-line"></i>
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- WRAPPER CONTENU PRINCIPAL -->
        <div class="main-wrapper">
            <!-- BANDEAU OBLIGATOIRE DU CAHIER DES CHARGES I4 -->
            <!-- Affiche : Nom de l'agent, Organisation, Établissement -->
            <header class="agent-banner">
                <div class="agent-identity">
                    <div class="agent-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="agent-meta">
                        <h3>{{ auth()->user()->name }}</h3>
                        <div class="agent-badges">
                            <span class="badge-role">Agent Organisation</span>
                            <span class="badge-org"><i class="ri-building-line mr-1"></i> {{ auth()->user()->organization?->name ?? 'Organisation centrale' }}</span>
                            <span class="badge-est"><i class="ri-map-pin-line mr-1"></i> {{ auth()->user()->establishment?->name ?? 'Tous les établissements' }}</span>
                        </div>
                    </div>
                </div>

                <div class="agent-actions">
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" style="display: flex; align-items: center; gap: 6px;">
                            <i class="ri-logout-circle-r-line"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </header>

            <!-- ZONE DE CONTENU -->
            <main class="content-area">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="ri-checkbox-circle-line"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        <i class="ri-error-warning-line"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
