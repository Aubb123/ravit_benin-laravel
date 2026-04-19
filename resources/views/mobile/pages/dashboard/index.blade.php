@extends('mobile/layouts/app')

@section('title')
    Tableau de bord - RaviT
@endsection

@section('content')
    {{-- Gestion des montants à payer --}}
    @include('mobile/layouts/includes/dashboard/gestions/du/box-du')


    {{-- Caution/crédit actif --}}
    @include('mobile/layouts/includes/dashboard/gestions/guarantee/box-guarantee')

    {{-- Solde du compte principal --}}
    @include('mobile/layouts/includes/dashboard/gestions/pay/box-pay')

    {{-- Mes commandes --}}
    <div class="rewards-box" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white;">
        <h5 class="sub-title">
            Mes Commandes
            <span class="icon-bx" data-bs-toggle="tooltip" data-bs-placement="top" title="Cette section affiche le nombre total de vos commandes. Cliquez sur 'Voir tout' pour afficher toutes vos commandes.">
                <i class="feather icon-shopping-bag"></i>
            </span>
        </h5>
        <h2 class="title fs-5">{{ getUserAuth()->orders()->count() }} Commandes</h2>
            <a href="{{ route('mobile.dashboard.orders.index') }}" class="btn redeem-btn">Voir tout</a>
            <a href="{{ route('mobile.packs.index') }}" class="btn redeem-btn" style="text-transform: none;">Nouvelle commande</a>
        <div class="bg-icon">
            <img src="assets/images/svg/shopping-bag.svg" alt="shopping bag">
        </div>
    </div>

    {{-- Programme d'Affiliation --}}
    <div class="rewards-box" style="background: linear-gradient(135deg, #ec4899, #db2777); color: white;">
        <h5 class="sub-title">Programme Partenaire<span class="icon-bx" data-bs-toggle="tooltip" data-bs-placement="top" title="Cette section affiche votre programme d'affiliation. Cliquez sur 'Inviter un ami' pour partager votre lien d'affiliation."><i class="feather icon-users"></i></span></h5>
        <h2 class="title fs-5">Invitez & Gagnez</h2>
            <!-- <a href="{{ route('mobile.dashboard.affiliates') }}" class="btn redeem-btn">Découvrir</a> -->
            <a href="{{ route('mobile.dashboard.affiliates') }}" class="btn redeem-btn" style="text-transform: none;">Inviter un ami</a>
        <div class="bg-icon">
            <img src="assets/images/svg/users.svg" alt="users">
        </div>
    </div>

    {{-- Mes Récompenses --}}
    <div class="rewards-box" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
        <h5 class="sub-title">Mes Récompenses<span class="icon-bx" data-bs-toggle="tooltip" data-bs-placement="top" title="Cette section affiche vos récompenses. Cliquez sur 'Découvrir' pour en savoir plus."><i class="feather icon-gift"></i></span></h5>
        <h2 class="title fs-5">{{ getUserAuth()->reward_points }} Point(s)</h2>
            <a href="{{ route('mobile.dashboard.rewards-point') }}" class="btn redeem-btn">Détails</a>
        <div class="bg-icon">
            <img src="assets/images/svg/gift.svg" alt="gift">
        </div>
    </div>
 
@endsection