<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Layout de l'Espace Hôte avec bandeau d'identification et menu dynamique via MenuRegistry -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Hôte d\'accueil — AYWA')</title>
    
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
        .sidebar { width: 250px; background: #132E27; color: white; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-header { padding: 24px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .sidebar-nav { padding: 16px 12px; flex: 1; display: flex; flex-direction: column; gap: 4px; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 14px; border-radius: var(--r-sm); color: #A7F3D0; text-decoration: none; font-size: 0.92rem; font-weight: 500; transition: all 0.2s; }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: white; }
        .nav-item.active { background: var(--emerald); color: white; }
        .nav-item i { font-size: 1.2rem; }
        .main-wrapper { flex: 1; display: flex; flex-direction: column; overflow-x: hidden; }
        .host-banner { background: white; border-bottom: 1px solid var(--border-subtle); padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        .host-identity { display: flex; align-items: center; gap: 16px; }
        .host-avatar { width: 44px; height: 44px; border-radius: 50%; background: var(--emerald-light); color: var(--emerald); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; }
        .host-meta h3 { margin: 0; font-size: 1.05rem; font-weight: 700; color: var(--text-main); }
        .host-badges { display: flex; align-items: center; gap: 8px; margin-top: 4px; font-size: 0.85rem; }
        .badge-role { background: #ECFDF5; color: #047857; padding: 2px 8px; border-radius: 12px; font-weight: 600; font-size: 0.75rem; }
        .badge-org { background: #F1F5F9; color: #475569; padding: 2px 8px; border-radius: 12px; font-weight: 600; font-size: 0.75rem; }
        .badge-est { background: #FEF3C7; color: #B45309; padding: 2px 8px; border-radius: 12px; font-weight: 600; font-size: 0.75rem; }
        .content-area { padding: 32px; flex: 1; }
        .alert { padding: 14px 18px; border-radius: var(--r-sm); margin-bottom: 24px; font-size: 0.95rem; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
        .alert-error { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }
    </style>
</head>
<body>
    <div class="app-shell">
        <!-- SIDEBAR DE NAVIGATION HÔTE -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ url('/') }}" class="brand" style="color: white; text-decoration: none;">
                    <div class="brand-mark">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                            <path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                            <circle cx="12" cy="8" r="2" fill="#10B981"/>
                        </svg>
                    </div>
                    <div class="brand-name">aywa<span class="brand-period" style="color: #10B981;">.</span></div>
                </a>
            </div>

            <!-- MENU HÔTE DYNAMIQUE RÉCUPÉRÉ DU MENUREGISTRY (I5, I6, I7 enrichiront sans toucher au layout) -->
            <nav class="sidebar-nav">
                @php
                    $menuItems = app(\App\Support\MenuRegistry::class)->get('host');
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

            <!-- BOUTON SE DÉCONNECTER -->
            <div style="padding: 16px; border-top: 1px solid rgba(255,255,255,0.08);">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-item" style="width: 100%; background: transparent; border: none; cursor: pointer; color: #FCA5A5;">
                        <i class="ri-logout-box-r-line"></i>
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- CONTENU PRINCIPAL -->
        <div class="main-wrapper">
            <!-- BANDEAU OBLIGATOIRE DU CAHIER DES CHARGES I4 -->
            <!-- Affiche : Nom de l'hôte, Organisation et Établissement -->
            <header class="host-banner">
                <div class="host-identity">
                    <div class="host-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="host-meta">
                        <h3>{{ auth()->user()->name }}</h3>
                        <div class="host-badges">
                            <span class="badge-role">Hôte d'accueil</span>
                            <span class="badge-org"><i class="ri-building-line mr-1"></i> {{ auth()->user()->organization?->name ?? 'Organisation' }}</span>
                            <span class="badge-est"><i class="ri-map-pin-line mr-1"></i> {{ auth()->user()->establishment?->name ?? 'Établissement affecté' }}</span>
                        </div>
                    </div>
                </div>

                <div class="host-actions">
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
