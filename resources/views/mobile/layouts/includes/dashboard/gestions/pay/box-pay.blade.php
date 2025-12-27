{{-- Solde du compte principal --}}
<div class="rewards-box" style="background: linear-gradient(135deg, #efad44ff, #dc5d26ff); color: white;">
    
    <h5 class="sub-title">
        Solde Principal
        <span class="icon-bx" data-bs-toggle="tooltip" data-bs-placement="top" title="Cette section affiche le solde de votre compte principal.">
            <i class="feather icon-credit-card"></i>
        </span>
    </h5>
    
    <h2 class="title fs-5">{{ getUserAuth()->balance }} FCFA</h2>

    @if(request()->routeIs('mobile.dashboard.index'))
        <a href="{{ route('mobile.pay.navigation_bar') }}" class="btn redeem-btn">Gérer</a>
    @endif
        {{-- <a href="{{ route('mobile.deposits.pay.create') }}" class="btn redeem-btn" style="text-transform: none;">Recharger mon compte</a> --}}

    <div class="bg-icon">
        <img src="assets/images/svg/wallet.svg" alt="wallet">
    </div>
</div> 