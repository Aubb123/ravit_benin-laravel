@extends('errors::minimal')

@section('content')
<div class="dz-authentication-area">
    <div class="main-logo">
        @include('auth/includes/logo')
    </div>
</div>
<div class="error-page">
    <div class="icon-bx mb-3">
        <img src="{{ asset(getEnvFolder() . 'mobile/assets/images/error2.png') }}" alt="">
    </div>
    <div class="clearfix m-3">
        <h4 class="title text-primary">Error 401, Accès non autorisé</h4>
        <p>Désolé, vous n'avez pas l'autorisation d'accéder à cette page.  L'accès à cette ressource est refusé parce que l'utilisateur ou le client n'a pas fourni d'identifiants d'authentification valides ou n'a pas réussi à s'authentifier.</p>
        <a href="{{ route('mobile.index') }}" class="btn btn-primary">Retour à l'accueil</a>
    </div>
</div>
<div class="error-img">
    <img src="{{ asset(getEnvFolder() . 'mobile/assets/images/error.png') }}" alt="">
</div>
@endsection
