@extends('layout')
@section('title','Renouveler les codes de secours')
@section('content')
<div class="auth-card centered">
    <div class="shield-icon">!</div>
    <div class="section-kicker">CODES ÉPUISÉS</div>
    <h1>Renouvelez vos codes avant de continuer.</h1>
    <p class="muted">Le dernier code a été validé, mais aucun accès au compte n’est accordé avant la création d’un nouveau jeu. Confirmez votre mot de passe pour recevoir huit nouveaux codes.</p>
    <form method="post" action="{{ route('2fa.backup-regenerate-after-login') }}" class="form-stack">
        @csrf
        <label>Mot de passe actuel<input type="password" name="password" autocomplete="current-password" required></label>
        <button class="primary-button">Générer 8 nouveaux codes <span>→</span></button>
    </form>
</div>
@endsection
