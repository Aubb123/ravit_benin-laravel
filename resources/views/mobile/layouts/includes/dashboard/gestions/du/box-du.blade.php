{{-- Gestion des montants à payer --}}
<div class="rewards-box" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white;">
    <h5 class="sub-title">
        Gestion des montants à payer
        <span class="icon-bx" data-bs-toggle="tooltip" data-bs-placement="top" title="Cette section affiche le montant total de vos commandes non payées. Cliquez sur 'Régler mes impayés' pour effectuer le paiement.">
            <i class="feather icon-alert-circle"></i>
        </span>
    </h5>
    <h2 class="title fs-5">{{ get_totalAmountDue()['unpaidOrders'] }} FCFA</h2>
    @if(request()->routeIs('mobile.dashboard.index'))
    <a href="{{ route('mobile.orders.notpaid') }}" class="btn redeem-btn" style="text-transform: none;">Régler mes impayés</a>
    @endif
    <div class="bg-icon">
        <img src="assets/images/svg/alert-circle.svg" alt="alert">
    </div>
</div>