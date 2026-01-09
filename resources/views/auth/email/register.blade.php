
@extends('mobile/layouts/app')

@section('title')
    Inscription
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
			<h3 class="title">Créer un compte</h3>
			<p>Inscrivez-vous dès maintenant et profitez de repas sans payer immédiatement.</p>
		</div>
		<div class="account-section">
			<form class="m-b20" method="POST" action="{{ route('register.store') }}">
				@csrf
				<div class="mb-4">
					<label class="form-label" for="email">E-mail</label>
					<div class="input-group input-mini input-lg">
						<input type="email" id="email" class="form-control" name="email" value="{{ old('email', '') }}" placeholder="johndoe@gmail.com" required>
					</div>
					@error('email') <div class="text-danger">{{ $message }}</div> @enderror
				</div>
				<div class="m-b30">
					<label class="form-label" for="password">Mot de passe</label>
					<div class="input-group input-mini input-lg">
						<input type="password" id="password" class="form-control dz-password" name="password" required>
						<span class="input-group-text show-pass"> 
							<i class="icon feather icon-eye-off eye-close"></i>
							<i class="icon feather icon-eye eye-open"></i>
						</span>
					</div>
					@error('password') <div class="text-danger">{{ $message }}</div> @enderror
				</div>
				<div class="m-b30">
					<label class="form-label" for="password_confirmation">Confirmez votre mot de passe</label>
					<div class="input-group input-mini input-lg">
						<input type="password" id="password_confirmation" class="form-control dz-password" name="password_confirmation" required>
						<span class="input-group-text show-pass"> 
							<i class="icon feather icon-eye-off eye-close"></i>
							<i class="icon feather icon-eye eye-open"></i>
						</span>
					</div>
					@error('password_confirmation') <div class="text-danger">{{ $message }}</div> @enderror
				</div>

				<!-- Faire un champs pour entre le code parrainage -->
				<div class="mb-4">
					<label class="form-label" for="referral_code">Code de parrainage (facultatif)</label>
					<div class="input-group input-mini input-lg">
						<input type="text" id="referral_code" class="form-control" name="referral_code" value="{{ old('referral_code', request('ref', '')) }}" placeholder="Entrez le code de parrainage">
					</div>
					@error('referral_code') <div class="text-danger">{{ $message }}</div> @enderror
				</div>

				<div class="mb-4">
					<p class="form-text">
						<input type="checkbox" name="sign_agree_check" id="accept-policy" {{ old('sign_agree_check') ? 'checked' : '' }} required>
						J'accepte les <a href="{{ route('mobile.terms.and.conditions') }}" class="link">conditions d'utilisation</a>
						et la <a href="{{ route('mobile.privacy.policy') }}" class="link" >politique de confidentialité</a>
						.
					</p>
					@error('sign_agree_check')<span class="text-danger">{{ $message }}</span> @enderror
				</div>

				<button type="submit" class="btn btn-thin btn-lg w-100 btn-primary rounded-xl">S'inscrire</button>

			</form>
			<div class="text-center">
				<p class="form-text">J'ai déjà un compte <a href="{{ route('login') }}" class="link">Se connecter</a></p>
			</div>
		</div>	
	</div>
@endsection