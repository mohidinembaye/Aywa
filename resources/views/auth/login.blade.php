<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Écran de connexion unifiée Web (session) pour Hôtes, Agents et Administrateurs -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — AYWA</title>

    <!-- Polices AYWA -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Icônes RemixIcon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">

    <!-- Feuille de style centrale -->
    <link rel="stylesheet" href="{{ asset('css/aywa.css') }}">

    <style>
        body {
            background-color: var(--bg-base);
            font-family: var(--font-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            margin: 0;
        }

        .auth-container {
            width: 100%;
            max-width: 440px;
        }

        .auth-card {
            background: white;
            border-radius: var(--r-md);
            border: 1px solid var(--border-subtle);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            padding: 36px;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-header .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            text-decoration: none;
        }

        .auth-title {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 6px 0;
        }

        .auth-subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--text-main);
        }

        .form-input {
            width: 100%;
            padding: 12px 14px;
            border-radius: var(--r-sm);
            border: 1px solid var(--slate-300);
            font-size: 0.95rem;
            font-family: inherit;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        .form-checkbox-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            font-size: 0.88rem;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: var(--r-sm);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-submit:hover {
            background: var(--primary-hover);
        }

        .alert {
            padding: 12px 16px;
            border-radius: var(--r-sm);
            margin-bottom: 20px;
            font-size: 0.88rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .alert-error {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .alert-success {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .demo-helpers {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px dashed var(--border-subtle);
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        .demo-helpers h4 {
            margin: 0 0 10px 0;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--slate-600);
        }

        .demo-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .btn-demo {
            padding: 4px 10px;
            border-radius: 6px;
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            font-size: 0.78rem;
            color: var(--slate-700);
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-demo:hover {
            background: var(--slate-200);
            color: var(--text-main);
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="{{ url('/') }}" class="brand">
                    <div class="brand-mark">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                            <path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                            <circle cx="12" cy="8" r="2" fill="#FF6B5B"/>
                        </svg>
                    </div>
                    <span class="brand-name" style="font-size: 1.5rem;">aywa<span class="brand-period">.</span></span>
                </a>
                <h1 class="auth-title">Connexion à votre espace</h1>
                <p class="auth-subtitle">Accédez à votre espace Hôte, Agent ou Administrateur</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="ri-checkbox-circle-line" style="font-size: 1.1rem;"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <i class="ri-error-warning-line" style="font-size: 1.1rem;"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="form-input" placeholder="nom@organisation.sn">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" id="password" name="password" required class="form-input" placeholder="••••••••">
                </div>

                <div class="form-checkbox-wrapper">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span>Se souvenir de moi</span>
                    </label>
                    <a href="{{ url('/') }}" style="color: var(--text-muted); text-decoration: none;">Retour au site</a>
                </div>

                <button type="submit" class="btn-submit">
                    Se connecter <i class="ri-arrow-right-line ml-1"></i>
                </button>
            </form>

            @if(config('app.demo_login_enabled'))
                <div class="demo-helpers">
                    <h4>Comptes de test rapide</h4>
                    <div class="demo-buttons">
                        <button type="button" class="btn-demo" onclick="fillCreds('admin@aywa.sn', @js(config('app.demo_admin_password')))">Admin</button>
                        <button type="button" class="btn-demo" onclick="fillCreds('agent.banque@horizon.sn', 'password')">Agent Banque</button>
                        <button type="button" class="btn-demo" onclick="fillCreds('hote.plateau@horizon.sn', 'password')">Hôte Banque</button>
                        <button type="button" class="btn-demo" onclick="fillCreds('agent.clinique@clinique.sn', 'password')">Agent Clinique</button>
                        <button type="button" class="btn-demo" onclick="fillCreds('hote.clinique@clinique.sn', 'password')">Hôte Clinique</button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function fillCreds(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
