
@extends('mobile/layouts/app')

@section('title')
    Nouveau mot de passe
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
            <h3 class="title">La sécurité commence par un mot de passe fort</h3>
            <p>Pas de panique, ça arrive. Entrez votre adresse email et on vous envoie un lien pour réinitialiser votre mot de passe.</p>
        </div>
        <div class="#">
            <form class="#" method="POST" action="{{ route('forgot.password.update.new.password', $token) }}">
                @csrf
                @method('PUT')
				<div class="#">
					<label class="form-label" for="password">Mot de passe</label>
					<div class="input-group">
						<input type="password" id="password" class="form-control dz-password" name="password" required>
						<span class="input-group-text show-pass"> 
							<i class="icon feather icon-eye-off eye-close"></i>
							<i class="icon feather icon-eye eye-open"></i>
						</span>
					</div>
					@error('password') <div class="text-danger">{{ $message }}</div> @enderror
				</div>
				<div class="mt-3 mb-4">
					<label class="form-label" for="password_confirmation">Confirmez votre mot de passe</label>
					<div class="input-group">
						<input type="password" id="password_confirmation" class="form-control dz-password" name="password_confirmation" required>
						<span class="input-group-text show-pass"> 
							<i class="icon feather icon-eye-off eye-close"></i>
							<i class="icon feather icon-eye eye-open"></i>
						</span>
					</div>
					@error('password_confirmation') <div class="text-danger">{{ $message }}</div> @enderror
				</div>

                <button type="submit" class="btn btn-thin btn-lg w-100 btn-primary rounded-xl mb-3">Sauvegarder</button>

                <input type="hidden" name="otp_code" value="{{$otp_code}}">
                @error('otp_code')<span class="text-danger">{{ $message }}</span> @enderror

                <input type="hidden" name="token" value="{{ old('token', $token) }}">
                @error('token')<span class="text-danger">{{ $message }}</span> @enderror

            </form>
            <div class="text-center">
                <p class="form-text">Je n'ai pas de compte <a href="{{ route('register') }}" class="link">S'inscrire</a></p>
        
                <p class="form-text">J'ai déjà un compte <a href="{{ route('login') }}" class="link">Se connecter</a></p>
            </div>
        </div>	
    </div>
@endsection