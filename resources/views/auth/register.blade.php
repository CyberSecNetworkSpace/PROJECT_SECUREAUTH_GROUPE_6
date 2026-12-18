
@extends('layout')
@section('title','Créer un compte')
@section('content')<div class="auth-card"><div class="section-kicker">NOUVEAU COMPTE</div><h1>Commencez sereinement.</h1><p class="muted">Un mot de passe robuste, puis un second facteur quand vous êtes prêt.</p><form method="post" action="{{ route('register') }}" class="form-stack">
@csrf<div class="form-grid"><label>Prénom<input name="prenom" value="{{ old('prenom') }}" required></label><label>Nom<input name="nom" value="{{ old('nom') }}" required></label></div><label>E-mail<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label><label>Mot de passe<input type="password" name="password" autocomplete="new-password" required><small>10 caractères, une majuscule, une minuscule et un chiffre.</small></label><label>Confirmer le mot de passe<input type="password" name="password_confirmation" autocomplete="new-password" required></label><button class="primary-button">Créer mon compte <span>→</span></button></form><p class="form-foot">Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p></div>
@endsection
