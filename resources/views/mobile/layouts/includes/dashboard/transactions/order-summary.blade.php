<!-- Récapitulatif de la commande -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-6">
                <h6 class="mb-1">Montant total</h6>
                <strong class="text-primary">{{ $order->amount_total }} FCFA</strong>
            </div>
            <div class="col-6">
                <h6 class="mb-1">Montant payé</h6>
                <strong class="text-success">{{ $order->amount_paid }} FCFA</strong>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-6">
                <h6 class="mb-1">Reste à payer</h6>
                <strong class="text-warning">{{ $order->amount_total - $order->amount_paid }} FCFA</strong>
            </div>
            <div class="col-6">
                <h6 class="mb-1">Statut</h6>
                @if($order->payment_status == 'pending')
                    <span class="badge bg-warning">
                        <i class="fa fa-clock me-1"></i>
                        En attente
                    </span>
                @endif

                @if($order->payment_status == 'in_progress')
                    <span class="badge bg-info">
                        <i class="fa fa-spinner me-1"></i>
                        En cours
                    </span>
                @endif

                @if($order->payment_status == 'paid')
                    <span class="badge bg-success">
                        <i class="fa fa-check-circle me-1"></i>
                        Payée
                    </span>
                @endif

                @if($order->payment_status == 'cancelled')
                    <span class="badge bg-danger">
                        <i class="fa fa-exclamation-triangle me-1"></i>
                        Annulé
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>