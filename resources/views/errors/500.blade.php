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
        <h4 class="title text-primary">Error 500, Erreur interne du serveur</h4>
        <p>Une erreur interne du serveur s'est produite. Nous nous excusons pour la gêne occasionnée. Notre équipe technique est informée du problème et travaille à le résoudre.</p>
        <a href="{{ route('mobile.index') }}" class="btn btn-primary">Retour à l'accueil</a>
    </div>
</div>
<div class="error-img">
    <img src="{{ asset(getEnvFolder() . 'mobile/assets/images/error.png') }}" alt="">
</div>
@endsection
