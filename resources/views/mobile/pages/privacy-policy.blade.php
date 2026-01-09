@extends('mobile/layouts/app')

@section('title')
    Politique de confidentialité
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
			<h3 class="title">Politique de confidentialité</h3>
			<p> 
                La protection de vos données personnelles est une priorité pour nous. 
                Cette politique de confidentialité explique comment nous collectons, utilisons et protégeons vos informations lorsque vous utilisez notre application mobile. 
                En utilisant notre application, vous acceptez les pratiques décrites dans cette politique.
            </p>
		</div>


    </div>
@endsection