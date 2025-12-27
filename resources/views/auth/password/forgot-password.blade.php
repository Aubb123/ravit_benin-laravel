@extends('mobile/layouts/app')

@section('title')
    Mot de passe oublié ?
@endsection

@section('content')
    <div class="dz-authentication-area">
        <div class="main-logo">
            <a href="javascript:void(0);" class="back-btn">
                <i class="feather icon-arrow-left"></i>
            </a>

            @include('auth/includes/logo')
            
        </div>
        <div class="section-head">
            <h3 class="title" style="text-transform: none;">Mot de passe oublié ?</h3>
            <p style="text-transform: none;">Pas de panique, ça arrive. Entrez votre adresse email et on vous envoie un lien pour réinitialiser votre mot de passe.</p>
        </div>
        <div class="account-section">
            <form class="m-b20" method="POST" action="{{ route('forgot.password.send.link') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label" for="email">E-mail</label>
                    <div class="input-group input-mini input-lg">
                        <input type="email" id="email" class="form-control" name="email" value="{{ old('email', '') }}" placeholder="johndoe@gmail.com" required>
                    </div>
                    @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-thin btn-lg w-100 btn-primary rounded-xl">Envoyer le code</button>

            </form>
            <div class="text-center">
                <p class="form-text">Je n'ai pas de compte <a href="{{ route('register') }}" class="link">S'inscrire</a></p>
        
                <p class="form-text">J'ai déjà un compte <a href="{{ route('login') }}" class="link">Se connecter</a></p>
            </div>
        </div>	
    </div>
@endsection