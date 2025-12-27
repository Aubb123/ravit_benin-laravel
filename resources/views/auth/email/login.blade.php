
@extends('mobile/layouts/app')

@section('title')
    Connexion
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
			<h3 class="title">Se connecter</h3>
			<p>Manger dignement sans attendre la fin du mois ? C'est possible avec RaviT</p>
		</div>
		<div class="account-section">
			<form class="m-b20" method="POST" action="{{ route('login.store') }}">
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

				<div class="mb-4">
					<p class="form-text">
						<a href="{{ route('forgot.password') }}" class="link ms-2" >Mot de passe oublié ?</a> 
					</p>
				</div>

				<button type="submit" class="btn btn-thin btn-lg w-100 btn-primary rounded-xl">Se connecter</button>

			</form>
			<div class="text-center">
				<p class="form-text">Je n'ai pas de compte <a href="{{ route('register') }}" class="link">S'inscrire</a></p>
			</div>
		</div>	
	</div>
@endsection