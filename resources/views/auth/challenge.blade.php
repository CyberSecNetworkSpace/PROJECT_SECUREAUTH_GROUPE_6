
@extends('layout')
@section('title','Vérification 2FA')
@section('content')<div class="auth-card centered"><div class="shield-icon">⌁</div><div class="section-kicker">SECONDE ÉTAPE</div><h1>Confirmez votre identité.</h1><p class="muted">Saisissez le code à 6 chiffres affiché dans votre application d’authentification, ou l’un de vos codes de secours.</p><form method="post" action="{{ route('2fa.verify') }}" class="form-stack">
@csrf<label>Code de vérification<input class="code-input" name="code" inputmode="numeric" maxlength="20" autocomplete="one-time-code" placeholder="000 000" required autofocus></label><button class="primary-button">Vérifier <span>→</span></button></form><div class="info-note">Les codes TOTP fonctionnent sans connexion internet. 5 erreurs consécutives déclenchent une protection temporaire.</div></div>
@endsection
