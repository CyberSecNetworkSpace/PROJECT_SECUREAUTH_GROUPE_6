
@extends('layout')
@section('title','Activer la 2FA')
@section('content')<div class="page-heading"><div><div class="section-kicker">CENTRE DE SÉCURITÉ</div><h1>Double authentification</h1><p class="muted">Ajoutez une seconde barrière en moins d’une minute.</p></div><a href="{{ route('dashboard') }}" class="ghost-button">Retour</a></div>
@if(!session('2fa:pending_secret'))<div class="security-grid"><section class="panel"><span class="step">01</span><h3>Confirmez votre mot de passe</h3><p class="muted">Cette étape empêche une activation par une session laissée ouverte.</p><form method="post" action="{{ route('2fa.start') }}" class="form-stack">
@csrf<label>Mot de passe actuel<input type="password" name="password" required></label><button class="primary-button">Générer mon QR code <span>→</span></button></form></section><section class="panel muted-panel"><div class="panel-icon">◉</div><h3>Pourquoi activer la 2FA ?</h3><p>Même si votre mot de passe est découvert, votre compte reste protégé par un code qui change toutes les 30 secondes.</p></section></div>
@else
@php $secret=session('2fa:pending_secret'); $uri=app(\App\Services\TotpService::class)->provisioningUri($secret,auth()->user()->email,'SecureAuth');
@endphp<div class="setup-flow"><section class="panel qr-panel"><span class="step">02</span><h3>Scannez ce QR code</h3><p class="muted">Google Authenticator, FreeOTP ou Aegis.</p><div id="qrcode" data-otpauth="{{ $uri }}"></div><p class="manual-secret">Clé manuelle <strong>{{ $secret }}</strong></p></section><section class="panel"><span class="step">03</span><h3>Validez l’activation</h3><p class="muted">Saisissez le code affiché par l’application.</p><form method="post" action="{{ route('2fa.confirm') }}" class="form-stack">
@csrf<label>Code à 6 chiffres<input class="code-input" name="code" inputmode="numeric" maxlength="6" required autofocus></label><button class="primary-button">Activer la protection <span>→</span></button></form></section></div>
@endif
@endsection
