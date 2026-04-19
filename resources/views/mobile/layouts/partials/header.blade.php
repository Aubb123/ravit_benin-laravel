@if(in_array(Route::currentRouteName(), ['mobile.index']))
    <!-- Header -->
    <header class="header py-2 mx-auto">
        <div class="header-content">
            <div class="left-content">
                <div class="info">
                    <p class="text m-b10">Connecté en tant que :</p>
                    <h3 class="title">{{getUserAuth()->fullname}}</h3>
                </div>
            </div>
            <div class="mid-content"></div>
            <div class="right-content d-flex align-items-center gap-4">
                <a href="javascript:void(0);" class="icon dz-floating-toggler">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="2" width="20" height="3" rx="1.5" fill="#5F5F5F"/>
                        <rect y="18" width="20" height="3" rx="1.5" fill="#5F5F5F"/>
                        <rect x="4" y="10" width="20" height="3" rx="1.5" fill="#5F5F5F"/>
                    </svg>
                </a>
            </div>
        </div>
    </header>
    <!-- Header -->
@else
    <!-- Header -->
    <header class="header header-sticky border-bottom">
		<div class="header-content">
			<div class="left-content">
				<a href="javascript:void(0);" class="back-btn">
					<i class="feather icon-arrow-left"></i>
				</a>
			</div>
			<div class="mid-content">
				<h4 class="title"><a href="{{ route('mobile.index') }}" class="text-primary">{{config('app.name')}}</a></h4>
                <!-- Version ultra compacte -->
                <div class="d-flex justify-content-center gap-1 flex-wrap">
                    <a href="{{ route('mobile.guarantee.navigation_bar') }}">
                        <small class="badge bg-success bg-opacity-10 text-success" style="font-size: 0.55rem;">
                            Crédit actif: {{getUserAuth()->caution_balance}} FCFA
                        </small>
                    </a>
                    {{--<small class="badge bg-primary bg-opacity-10" style="font-size: 0.55rem;">
                        Solde: {{getUserAuth()->balance}} FCFA
                    </small>--}}
                    <a href="{{ route('mobile.orders.notpaid') }}">
                        <small class="badge bg-danger bg-opacity-10 text-danger" style="font-size: 0.55rem;">
                            A payer: {{ get_totalAmountDue()['unpaidOrders'] }} FCFA
                        </small>
                    </a>
                </div>
			</div>
            <div class="right-content d-flex align-items-center gap-4">
                <a href="javascript:void(0);" class="icon dz-floating-toggler">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="2" width="20" height="3" rx="1.5" fill="#5F5F5F"/>
                        <rect y="18" width="20" height="3" rx="1.5" fill="#5F5F5F"/>
                        <rect x="4" y="10" width="20" height="3" rx="1.5" fill="#5F5F5F"/>
                    </svg>
                </a>
            </div>
		</div>
	</header>
    <!-- Header -->
@endif