<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SecureAuth')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="shell">
        <aside class="brand-panel">
            <div class="brand-mark">✦</div>
            <div class="eyebrow">SECURITY PLATFORM</div>
            <h2>Votre identité.<br><em>Protégée.</em></h2>
            <p>Une authentification moderne, locale et sans dépendance à un service externe.</p>
            <div class="trust-list">
                <div><span>◉</span> Chiffrement et hachage</div>
                <div><span>◉</span> TOTP hors ligne</div>
                <div><span>◉</span> Récupération maîtrisée</div>
            </div>
        </aside>

        <main class="content">
            <div class="topbar">
                <a class="wordmark" href="{{ auth()->check() ? route('dashboard') : route('login') }}">
                    <span class="mini-mark">✦</span> SecureAuth
                </a>

               
@auth
                    <div class="top-actions">
                        <span class="user-chip">{{ auth()->user()->prenom ?: auth()->user()->name }}</span>
                        <form method="post" action="{{ route('logout') }}">
                            
@csrf
                            <button class="link-button" type="submit">Se déconnecter</button>
                        </form>
                    </div>
               
@endauth
            </div>

            <div class="content-inner">
               
@if (session('success'))
                    <div class="flash success">✓ {{ session('success') }}</div>
               
@endif

               
@if ($errors->any())
                    <div class="flash error">{{ $errors->first() }}</div>
               
@endif

                @yield('content')
            </div>

            <footer>SecureAuth · Projet TOTP · RFC 6238 · {{ date('Y') }}</footer>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
