@extends('mobile/layouts/app')

@section('title')
    Annuler la livraison #{{ $orderDeliverie->token }}
@endsection

@section('content')

    @if($orderDeliverie->order->payment_status == 'paid')
        @include('mobile/layouts/includes/dashboard/orderDeliveries/if-paid-order') <!-- Si la commande est déjà payée -->
    @endif

    @if($orderDeliverie->order->payment_status == 'pending' || $orderDeliverie->order->payment_status == 'in_progress')
        @include('mobile/layouts/includes/dashboard/orderDeliveries/if-not-paid-order') <!-- Si la commande n'est pas encore payée -->
    @endif

@endsection