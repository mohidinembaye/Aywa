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
                <a href="{{ url('/') }}" class="nav-link" id="navHomeLink" onclick="if(window.navigate){event.preventDefault();navigate('landing');}">
                    Accueil
                </a>
                <a href="{{ url('/catalog') }}" class="nav-link" id="navOrgsLink" onclick="if(window.navigate){event.preventDefault();navigate('orgs');}">
                    Établissements
                </a>
                <a href="{{ url('/tickets/track') }}" class="nav-link" id="navTrackLink" onclick="if(window.navigate){event.preventDefault();navigate('track');}">
                    <i class="ri-ticket-2-line" style="vertical-align:middle;margin-right:2px;"></i> Suivre un ticket
                    <span id="navTicketDot" style="display:none;width:7px;height:7px;border-radius:50%;background:var(--primary);display:inline-block;margin-left:4px;vertical-align:middle;animation:pulse 1.5s infinite;"></span>
                </a>

                <!-- Dropdown Espaces Métier (Prototype & Test Multi-rôles) -->
                <div class="nav-dropdown-wrapper" id="espacesDropdownWrapper">
                    <button type="button" class="nav-dropdown-btn" id="espacesDropdownBtn" onclick="toggleEspacesDropdown(event)" aria-haspopup="true" aria-expanded="false">
                        <i class="ri-user-settings-line" style="color:var(--primary);"></i>
                        <span id="espacesCurrentLabel">Espaces Métier</span>
                        <i class="ri-arrow-down-s-line" id="espacesChevron" style="transition:transform 0.2s;"></i>
                    </button>
                    <div class="nav-dropdown-menu" id="espacesDropdownMenu" role="menu">
                        <div class="dropdown-header-block">
                            <span class="dropdown-title">Portails Professionnels</span>
                            <span class="dropdown-subtitle">Basculez d'espace en un clic</span>
                        </div>
                        <button type="button" class="dropdown-link-item" onclick="switchSpace('agent')" role="menuitem">
                            <div class="dropdown-item-content">
                                <div class="dropdown-item-icon"><i class="ri-user-star-line"></i></div>
                                <div class="dropdown-item-text">
                                    <div class="main-text">Agent de Guichet</div>
                                    <div class="sub-text">Amadou Diallo · Guichet 3</div>
                                </div>
                            </div>
                            <i class="ri-arrow-right-s-line text-slate-400"></i>
                        </button>
                        <button type="button" class="dropdown-link-item" onclick="switchSpace('host')" role="menuitem">
                            <div class="dropdown-item-content">
                                <div class="dropdown-item-icon" style="color:var(--secondary);background:var(--secondary-light);"><i class="ri-qr-scan-2-line"></i></div>
                                <div class="dropdown-item-text">
                                    <div class="main-text">Hôte d'Accueil</div>
                                    <div class="sub-text">Mariama / Fatou · Scan & Borne</div>
                                </div>
                            </div>
                            <i class="ri-arrow-right-s-line text-slate-400"></i>
                        </button>
                        <button type="button" class="dropdown-link-item" onclick="switchSpace('admin')" role="menuitem">
                            <div class="dropdown-item-content">
                                <div class="dropdown-item-icon" style="color:var(--emerald);background:var(--emerald-light);"><i class="ri-shield-check-line"></i></div>
                                <div class="dropdown-item-text">
                                    <div class="main-text">Supervision Admin</div>
                                    <div class="sub-text">Administrateur · Audit Trail</div>
                                </div>
                            </div>
                            <i class="ri-arrow-right-s-line text-slate-400"></i>
                        </button>
                        <button type="button" class="dropdown-link-item" onclick="switchSpace('waiting_room')" role="menuitem">
                            <div class="dropdown-item-content">
                                <div class="dropdown-item-icon" style="color:#6366F1;background:#EEF2FF;"><i class="ri-tv-line"></i></div>
                                <div class="dropdown-item-text">
                                    <div class="main-text">Écran TV Salle d'attente</div>
                                    <div class="sub-text">Affichage grand format en direct</div>
                                </div>
                            </div>
                            <i class="ri-arrow-right-s-line text-slate-400"></i>
                        </button>

                        <div style="padding:6px 4px;">
                            <button type="button" class="dropdown-test-btn" onclick="triggerSimulateCall(event)" title="Appelle le ticket suivant pour observer la synchronisation en temps réel">
                                <span><i class="ri-flashlight-line mr-1"></i> Simuler un appel en direct</span>
                                <span style="font-size:0.65rem;background:#FFFFFF;border:1px solid var(--border-subtle);padding:2px 6px;border-radius:6px;text-transform:uppercase;">Test</span>
                            </button>
                        </div>

                        <div class="dropdown-footer-links">
                            <a href="{{ url('/dev/login-agent') }}" title="Connexion rapide rôle Agent">Dev Login</a>
                            <a href="{{ url('/agent/tickets') }}" title="Page complète Laravel Guichet">Portail Agent</a>
                            <a href="{{ url('/admin/audit') }}" title="Page complète Laravel Audit">Audit Admin</a>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-primary btn-sm" onclick="if(window.openTakeTicketModal){openTakeTicketModal();}else{window.location.href='{{ url('/catalog') }}';}">
                    Prendre un ticket <i class="ri-arrow-right-up-line ml-1"></i>
                </button>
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

    <script>
        function toggleEspacesDropdown(e) {
            if (e) e.stopPropagation();
            const menu = document.getElementById('espacesDropdownMenu');
            const btn = document.getElementById('espacesDropdownBtn');
            const chevron = document.getElementById('espacesChevron');
            if (!menu) return;
            const isShowing = menu.classList.contains('show');
            if (isShowing) {
                menu.classList.remove('show');
                btn?.classList.remove('open');
                btn?.setAttribute('aria-expanded', 'false');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            } else {
                menu.classList.add('show');
                btn?.classList.add('open');
                btn?.setAttribute('aria-expanded', 'true');
                if (chevron) chevron.style.transform = 'rotate(180deg)';
            }
        }

        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('espacesDropdownWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                const menu = document.getElementById('espacesDropdownMenu');
                const btn = document.getElementById('espacesDropdownBtn');
                const chevron = document.getElementById('espacesChevron');
                if (menu && menu.classList.contains('show')) {
                    menu.classList.remove('show');
                    btn?.classList.remove('open');
                    btn?.setAttribute('aria-expanded', 'false');
                    if (chevron) chevron.style.transform = 'rotate(0deg)';
                }
            }
        });

        function switchSpace(spaceKey) {
            const menu = document.getElementById('espacesDropdownMenu');
            if (menu && menu.classList.contains('show')) {
                toggleEspacesDropdown();
            }
            if (window.navigate) {
                if (spaceKey === 'agent') window.navigate('agent_space');
                else if (spaceKey === 'host') window.navigate('host_space');
                else if (spaceKey === 'admin') window.navigate('admin_space');
                else if (spaceKey === 'waiting_room') window.navigate('waiting_room');
            } else {
                window.location.href = "{{ url('/') }}?view=" + spaceKey + (spaceKey === 'waiting_room' ? '' : '_space');
            }
        }

        function triggerSimulateCall(e) {
            if (e) e.stopPropagation();
            const menu = document.getElementById('espacesDropdownMenu');
            if (menu && menu.classList.contains('show')) {
                toggleEspacesDropdown();
            }
            if (window.simulateCallNext) {
                window.simulateCallNext();
            } else {
                window.location.href = "{{ url('/') }}?simulate=1";
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
