
@extends('layout')
@section('title','Connexion')
@section('content')<div class="auth-card"><div class="section-kicker">ESPACE SÉCURISÉ</div><h1>Bon retour.</h1><p class="muted">Connectez-vous pour accéder à votre espace.</p><form method="post" action="{{ route('login') }}" class="form-stack">
@csrf<label>E-mail<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label><label>Mot de passe<input type="password" name="password" autocomplete="current-password" required></label><label class="check"><input type="checkbox" name="remember"> Se souvenir de moi</label><button class="primary-button">Continuer <span>→</span></button></form><p class="form-foot">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p></div>
@endsection
