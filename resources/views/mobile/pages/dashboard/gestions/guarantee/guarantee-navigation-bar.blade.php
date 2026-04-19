@extends('mobile/layouts/app')

@section('title')
    dashboard/gestions/guarantee
@endsection

@section('content')

    <h4>Gestion crédit actif</h4>

    @include('mobile/layouts/includes/dashboard/gestions/guarantee/box-guarantee')

    <div class="rewards-list mb-3">
        <div class="row">

            @include('mobile/layouts/includes/dashboard/gestions/guarantee/guarantee-navigation-bar')

        </div>
    </div>

@endsection