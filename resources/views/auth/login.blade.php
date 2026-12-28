@extends('layouts.app')

@section('title', 'Connexion professionnelle — AYWA')

@section('content')
<section class="section section-tight">
  <div class="container-narrow auth-wrap">
    <div class="auth-card card">
      <header class="auth-head">
        <span class="brand-mark" aria-hidden="true">A</span>
        <span class="eyebrow">Espace professionnel</span>
        <h1 class="display-md">Connectez-vous à AYWA</h1>
        <p class="muted">Hôte d’accueil · Agent guichetier · Administrateur</p>
      </header>

      @if (config('app.demo_login_enabled'))
        <div class="auth-demo">
          <p class="field-label">Comptes de démonstration</p>
          <div class="cluster">
            <button type="button" class="btn btn-secondary btn-sm" onclick="fillDemo('admin@aywa.sn', @js(config('app.demo_admin_password')))">
              <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#shield-check"></use></svg> Admin
            </button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="fillDemo('agent.banque@horizon.sn', 'password')">
              <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#briefcase"></use></svg> Agent Banque
            </button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="fillDemo('hote.plateau@horizon.sn', 'password')">
              <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#user-check"></use></svg> Hôte Banque
            </button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="fillDemo('agent.clinique@clinique.sn', 'password')">
              <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#briefcase"></use></svg> Agent Clinique
            </button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="fillDemo('hote.clinique@clinique.sn', 'password')">
              <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#user-check"></use></svg> Hôte Clinique
            </button>
          </div>
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}" class="stack">
        @csrf
        <div class="field">
          <label class="field-label" for="email">Adresse e-mail</label>
          <input class="input @error('email') is-invalid @enderror" type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="username" required>
          @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label class="field-label" for="password">Mot de passe</label>
          <input class="input @error('password') is-invalid @enderror" type="password" name="password" id="password" autocomplete="current-password" required>
          @error('password')<p class="error" role="alert">{{ $message }}</p>@enderror
        </div>

        <label class="cluster small">
          <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
          Se souvenir de moi
        </label>

        <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
      </form>
    </div>
  </div>
</section>
@endsection

@if (config('app.demo_login_enabled'))
  @push('scripts')
    <script>
      function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
      }
    </script>
  @endpush
@endif
