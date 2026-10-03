<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'AYWA — Votre tour approche. Le temps vous appartient.')</title>
    
    <!-- Polices Google Fonts conformes au design Netlify & AYWA -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icônes RemixIcon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">

    <!-- Styles de base AYWA -->
    <link rel="stylesheet" href="{{ asset('css/aywa.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="@yield('body-class')">

    <!-- TOPBAR -->
    <header class="topbar @yield('topbar-class')" id="topbar">
        <div class="topbar-inner">
            <a href="{{ url('/') }}" class="brand" aria-label="Accueil AYWA">
                <div class="brand-mark">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                        <path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                        <circle cx="12" cy="8" r="2" fill="#FF6B5B"/>
                    </svg>
                </div>
                <div class="brand-name">aywa<span class="brand-period">.</span></div>
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="{{ url('/#comment-ca-marche') }}" class="nav-link hide-mobile">
                    Le concept
                </a>
                <a href="{{ url('/catalog') }}" class="nav-link">
                    Établissements
                </a>
                <a href="{{ url('/#liberte-totale') }}" class="nav-link hide-mobile">
                    À distance
                </a>

                <a href="{{ url('/catalog') }}" class="btn btn-primary btn-sm">
                    Prendre un ticket <i class="ri-arrow-right-up-line ml-1"></i>
                </a>
            </nav>
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <main>
        @yield('content')
    </main>

    <!-- PIED DE PAGE -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="brand mb-4" style="color:white;">
                        <div class="brand-mark">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                                <circle cx="12" cy="8" r="2" fill="#FF6B5B"/>
                            </svg>
                        </div>
                        <span class="brand-name">aywa<span class="brand-period">.</span></span>
                    </div>
                    <p style="color:var(--slate-400);max-width:320px;font-size:0.9rem;">
                        Votre tour avance. Votre journée aussi. Plateforme universelle et élégante de gestion de files d'attente pour usagers, hôtes, agents et administrateurs.
                    </p>
                </div>
                <div class="footer-col">
                    <h4>Navigation</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/') }}">Accueil</a></li>
                        <li><a href="{{ url('/catalog') }}">Établissements</a></li>
                        <li><a href="{{ url('/#comment-ca-marche') }}">Comment ça marche</a></li>
                        <li><a href="{{ url('/#liberte-totale') }}">Liberté totale</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Secteurs</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/catalog?category=banque') }}">Banques & Finances</a></li>
                        <li><a href="{{ url('/catalog?category=sante') }}">Santé & Cliniques</a></li>
                        <li><a href="{{ url('/catalog?category=administration') }}">Services Publics</a></li>
                        <li><a href="{{ url('/catalog?category=transport') }}">Transports</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Plateforme</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/health') }}">État du système</a></li>
                        <li><a href="{{ url('/api/v1/health') }}">API v1</a></li>
                        <li><a href="{{ url('/modules/dummy') }}">Modules</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} AYWA. Tous droits réservés. Conçu à Dakar.</span>
                <span>Fait avec excellence pour réinventer l'attente.</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
