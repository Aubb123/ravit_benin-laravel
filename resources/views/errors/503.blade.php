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
        <h4 class="title text-primary">Error 503, Service indisponible</h4>
        <p>Nous sommes actuellement en cours de maintenance ou le serveur est temporairement surchargé. Veuillez réessayer ultérieurement.</p>
        <a href="{{ route('mobile.index') }}" class="btn btn-primary">Retour à l'accueil</a>
    </div>
</div>
<div class="error-img">
    <img src="{{ asset(getEnvFolder() . 'mobile/assets/images/error.png') }}" alt="">
</div>
@endsection
