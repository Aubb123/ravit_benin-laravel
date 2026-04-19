{{-- Crédit actif --}}
<div class="rewards-box" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
    <h5 class="sub-title">
        Mon crédit actif

        <span class="icon-bx" data-bs-toggle="tooltip" data-bs-placement="top" title="Cette section affiche le montant total de votre crédit actif. Cliquez sur 'Gérer' pour modifier votre crédit actif.">
            <i class="feather icon-shield"></i>
        </span>
    
    </h5>

    <h2 class="title fs-5">{{ getUserAuth()->caution_balance }} FCFA</h2>	

    @if(request()->routeIs('mobile.dashboard.index'))
        <a href="{{ route('mobile.guarantee.navigation_bar') }}" class="btn redeem-btn">Gérer</a>
    @endif
    <a href="{{ route('mobile.deposits.guarantee.create') }}" class="btn redeem-btn" style="text-transform: none;">Recharger mon crédit actif</a>

    <div class="bg-icon">
        <img src="assets/images/svg/shield.svg" alt="crédit actif">
    </div>
</div>