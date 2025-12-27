@extends('mobile/layouts/app')

@section('title')
    dashboard/gestions/pay
@endsection

@section('content')

    <h4>Gestion solde</h4>

    @include('mobile/layouts/includes/dashboard/gestions/pay/box-pay')

    <div class="rewards-list mb-3">
        <div class="row">

            @include('mobile/layouts/includes/dashboard/gestions/pay/pay-navigation-bar')

        </div>
    </div>

@endsection