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
        <h4 class="title text-primary">Error 419, Jeton CSRF expiré</h4>
        <p class="#">Le jeton CSRF de la page a expiré ou est invalide. Cela peut se produire après une période d'inactivité prolongée.</p>
        <a href="{{ route('mobile.index') }}" class="btn btn-primary">Retour à l'accueil</a>
    </div>
</div>
<div class="error-img">
    <img src="{{ asset(getEnvFolder() . 'mobile/assets/images/error.png') }}" alt="">
</div>
@endsection
