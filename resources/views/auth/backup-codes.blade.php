
@extends('layout')
@section('title','Codes de secours')
@section('content')<div class="auth-card backup-card"><div class="success-icon">✓</div><div class="section-kicker">PROTECTION ACTIVE</div><h1>Gardez ces codes précieusement.</h1><p class="muted">Chaque code ne fonctionne qu’une seule fois. Copiez-les dans un gestionnaire de mots de passe ou imprimez-les, puis ne les partagez jamais.</p><div class="backup-grid">
@foreach($codes as $code)<code>{{ $code }}</code>
@endforeach</div><div class="warning-note">Ces codes ne seront plus affichés. Vérifiez que vous les avez bien sauvegardés.</div><a class="primary-button block-button" href="{{ route('dashboard') }}">J’ai sauvegardé mes codes <span>→</span></a></div>
@endsection
