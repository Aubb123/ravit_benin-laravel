<div class="#">
    <!-- Header de la livraison -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <h5 class="card-title text-danger">
                        <i class="fa fa-times-circle me-2"></i>
                        Annulation de la livraison
                    </h5>
                    <div class="d-flex justify-content-between align-items-center">
                        @if($orderDeliverie->order_status === 'pending')
                            <span class="badge bg-warning">
                                <i class="fa fa-clock me-1"></i>
                                En attente
                            </span>
                        @elseif($orderDeliverie->order_status === 'processing_in_progress')
                            <span class="badge bg-info">
                                <i class="fa fa-spinner me-1"></i>
                                Traitement en cours
                            </span>
                        @elseif($orderDeliverie->order_status === 'processing_completed')
                            <span class="badge bg-dark">
                                <i class="fa fa-check me-1"></i>
                                Traitement terminé
                            </span>
                        @elseif($orderDeliverie->order_status === 'delivery_in_progress')
                            <span class="badge bg-secondary">
                                <i class="fa fa-truck me-1"></i>
                                Livraison en cours
                            </span>
                        @elseif($orderDeliverie->order_status === 'cancel')
                            <span class="badge bg-danger">
                                <i class="fa fa-times me-1"></i>
                                Livraison annulée
                            </span>
                        @endif 
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Information sur la commande payée -->
    <div class="card mb-3 border-success">
        <div class="card-header bg-success text-white">
            <h6 class="mb-0">
                <i class="fa fa-check-circle me-2"></i>
                Commande payée directement
            </h6>
        </div>
        <div class="card-body">
            <div class="alert alert-success mb-0" role="alert">
                <i class="fa fa-money-bill-wave me-2"></i>
                Cette commande a été payée directement. 
                @if($orderDeliverie->order->payment_status === 'paid')
                    <strong>Paiement intégral effectué le {{ \Carbon\Carbon::parse($orderDeliverie->order->paid_at)->format('d/m/Y à H:i') }}</strong>
                @elseif($orderDeliverie->order->payment_status === 'partial')
                    <strong>Paiement partiel effectué.</strong>
                @endif
            </div>
        </div>
    </div>

    @php
        // Calcul du coût des produits périssables
        $perishableCost = 0;
        $hasPerishableProducts = false;
        
        if($product_to_be_delivereds && count($product_to_be_delivereds) > 0) {
            foreach($product_to_be_delivereds as $item) {
                if(isset($item['productData']['is_perishable']) && $item['productData']['is_perishable'] == 1) {
                    $hasPerishableProducts = true;
                    $perishableCost += $item['subtotal'];
                }
            }
        }

        // Montants déjà payés par le client
        $amountAlreadyPaid = $orderDeliverie->order->amount_paid ?? 0;
        $deliveryAmountPaid = $orderDeliverie->delivery_amount ?? 0;
        $totalPaid = $amountAlreadyPaid + $deliveryAmountPaid;
    @endphp

    @if($orderDeliverie->order_status === 'pending')
        {{-- SCÉNARIO 1 : Statut "pending" - Remboursement intégral --}}
        <div class="card mb-3 border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">
                    <i class="fa fa-check-circle me-2"></i>
                    Annulation sans pénalité
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-success mb-3" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-smile me-2"></i>
                        Bonne nouvelle !
                    </h6>
                    <p class="mb-2">
                        Votre commande est encore <strong>en attente</strong>. Vous pouvez l'annuler <strong class="text-success">sans aucune pénalité</strong>.
                    </p>
                    <hr>
                    <p class="mb-0">
                        <i class="fa fa-money-bill-wave me-1"></i>
                        <strong>Tous les montants déjà payés vous seront intégralement remboursés.</strong>
                    </p>
                </div>

                @if($totalPaid > 0)
                <div class="alert alert-info" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-calculator me-2"></i>
                        Détail du remboursement
                    </h6>
                    
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <tbody>
                                @if($amountAlreadyPaid > 0)
                                <tr>
                                    <td><i class="fa fa-check-circle text-success me-2"></i><strong>Montant de la commande payé :</strong></td>
                                    <td class="text-end text-success fw-bold">{{ number_format($amountAlreadyPaid, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                @endif
                                @if($deliveryAmountPaid > 0)
                                <tr>
                                    <td><i class="fa fa-check-circle text-success me-2"></i><strong>Frais de livraison payés :</strong></td>
                                    <td class="text-end text-success fw-bold">{{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                @endif
                            </tbody>
                            <tfoot class="table-success">
                                <tr>
                                    <th><i class="fa fa-wallet me-2"></i>Total à rembourser :</th>
                                    <th class="text-end">{{ number_format($totalPaid, 0, ',', ' ') }} FCFA</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Mode de remboursement -->
                <div class="alert alert-light border" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-info-circle me-2"></i>
                        Mode de remboursement
                    </h6>
                    <p class="mb-0">
                        Le remboursement sera effectué sur votre crédit actif
                    </p>
                </div>
                @else
                <div class="alert alert-info" role="alert">
                    <i class="fa fa-info-circle me-2"></i>
                    Aucun paiement n'a encore été effectué pour cette commande.
                </div>
                @endif
            </div>
        </div>
    @else
        {{-- SCÉNARIO 2 : Statut différent de "pending" - Pénalités appliquées --}}
        @php
            $penaltyAmount = $product_amount_total * 0.10; // Pénalité de 10%
            $totalDeductions = $penaltyAmount + $perishableCost; // Total des déductions
            
            // Calcul du remboursement net
            $grossRefund = $amountAlreadyPaid; // Ce qui devrait être remboursé
            $netRefund = max(0, $grossRefund - $totalDeductions); // Remboursement après déductions
            
            // Perte totale du client
            $totalLoss = $deliveryAmountPaid + $totalDeductions; // Frais livraison + pénalités
            
            // Si les déductions dépassent le montant payé, le client ne reçoit rien
            $excessDeductions = max(0, $totalDeductions - $grossRefund);
        @endphp

        <div class="card mb-3 border-danger">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0">
                    <i class="fa fa-exclamation-triangle me-2"></i>
                    Attention - Frais d'annulation applicables
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-danger mb-3" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-times-circle me-2"></i>
                        Annulation avec pénalités financières
                    </h6>
                    <p class="mb-2">
                        Votre commande ayant déjà quitté le statut <strong>"En attente"</strong>, toute annulation entraîne des frais qui seront déduits de votre remboursement.
                    </p>
                    <hr>
                    <p class="mb-1"><strong>Conséquences de l'annulation :</strong></p>
                    <ul class="mb-0">
                        @if($deliveryAmountPaid > 0)
                        <li>❌ <strong>Perte définitive</strong> des frais de livraison : <strong>{{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</strong></li>
                        @endif
                        @if($hasPerishableProducts)
                        <li>💰 <strong>Retenue</strong> pour produits périssables : <strong>{{ number_format($perishableCost, 0, ',', ' ') }} FCFA</strong></li>
                        @endif
                        <li>💰 <strong>Pénalité d'annulation</strong> (10% du montant) : <strong>{{ number_format($penaltyAmount, 0, ',', ' ') }} FCFA</strong></li>
                    </ul>
                </div>

                <!-- Détails financiers de l'annulation -->
                <div class="alert alert-warning" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-calculator me-2"></i>
                        Calcul détaillé du remboursement
                    </h6>
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th colspan="2" class="text-center">
                                        <i class="fa fa-money-bill-wave me-2"></i>
                                        Montants payés par vous
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($amountAlreadyPaid > 0)
                                <tr>
                                    <td><i class="fa fa-shopping-cart text-primary me-2"></i>Montant de la commande</td>
                                    <td class="text-end fw-bold">{{ number_format($amountAlreadyPaid, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                @endif
                                @if($deliveryAmountPaid > 0)
                                <tr>
                                    <td><i class="fa fa-truck text-primary me-2"></i>Frais de livraison</td>
                                    <td class="text-end fw-bold">{{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                @endif
                            </tbody>
                            <tfoot class="table-primary">
                                <tr>
                                    <th>Total payé</th>
                                    <th class="text-end">{{ number_format($totalPaid, 0, ',', ' ') }} FCFA</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="my-3 text-center">
                        <i class="fa fa-arrow-down fa-2x text-muted"></i>
                    </div>

                    <!-- Déductions appliquées -->
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-danger">
                                <tr>
                                    <th colspan="2" class="text-center">
                                        <i class="fa fa-minus-circle me-2"></i>
                                        Frais et pénalités retenus
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($deliveryAmountPaid > 0)
                                <tr class="table-light">
                                    <td><i class="fa fa-times-circle text-danger me-2"></i>Frais de livraison (non remboursables)</td>
                                    <td class="text-end fw-bold text-danger">- {{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                @endif
                                @if($hasPerishableProducts)
                                <tr>
                                    <td><i class="fa fa-leaf text-warning me-2"></i>Produits périssables</td>
                                    <td class="text-end fw-bold text-danger">- {{ number_format($perishableCost, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><i class="fa fa-exclamation-triangle text-danger me-2"></i>Pénalité d'annulation (10%)</td>
                                    <td class="text-end fw-bold text-danger">- {{ number_format($penaltyAmount, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-danger">
                                <tr>
                                    <th>Total des retenues</th>
                                    <th class="text-end">- {{ number_format($totalDeductions, 0, ',', ' ') }} FCFA</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="my-3 text-center">
                        <i class="fa fa-equals fa-2x text-muted"></i>
                    </div>

                    <!-- Montant final à rembourser -->
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <tbody>
                                <tr>
                                    <td>Montant brut à rembourser</td>
                                    <td class="text-end">{{ number_format($grossRefund, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                <tr>
                                    <td>Retenues appliquées</td>
                                    <td class="text-end text-danger">- {{ number_format($totalDeductions, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-success">
                                <tr>
                                    <th><i class="fa fa-wallet me-2"></i>Montant net remboursé</th>
                                    <th class="text-end {{ $netRefund > 0 ? 'text-success' : 'text-danger' }} fs-5">
                                        {{ number_format($netRefund, 0, ',', ' ') }} FCFA
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if($excessDeductions > 0)
                    <div class="alert alert-danger mt-3 mb-0">
                        <i class="fa fa-exclamation-circle me-2"></i>
                        <strong>Attention :</strong> Les frais d'annulation ({{ number_format($totalDeductions, 0, ',', ' ') }} FCFA) 
                        dépassent le montant payé ({{ number_format($grossRefund, 0, ',', ' ') }} FCFA). 
                        Vous ne recevrez aucun remboursement.
                    </div>
                    @endif
                </div>

                <!-- Récapitulatif visuel -->
                <div class="alert alert-dark" role="alert">
                    <h6 class="alert-heading text-center">
                        <i class="fa fa-chart-pie me-2"></i>
                        Récapitulatif de l'annulation
                    </h6>
                    <hr>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <p class="mb-1 small text-muted">Total payé</p>
                            <h5 class="text-primary mb-0">{{ number_format($totalPaid, 0, ',', ' ') }} FCFA</h5>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1 small text-muted">Total perdu</p>
                            <h5 class="text-danger mb-0">{{ number_format($totalLoss, 0, ',', ' ') }} FCFA</h5>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1 small text-muted">Remboursé</p>
                            <h5 class="{{ $netRefund > 0 ? 'text-success' : 'text-muted' }} mb-0">
                                {{ number_format($netRefund, 0, ',', ' ') }} FCFA
                            </h5>
                        </div>
                    </div>
                    
                    @if($netRefund > 0)
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fa fa-info-circle me-1"></i>
                            Vous perdez {{ number_format($totalLoss, 0, ',', ' ') }} FCFA sur les {{ number_format($totalPaid, 0, ',', ' ') }} FCFA payés
                            ({{ number_format(($totalLoss / $totalPaid) * 100, 1) }}% du montant total)
                        </small>
                    </div>
                    @endif
                </div>

            </div>
        </div>
    @endif

    <!-- Résumé de la commande -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fa fa-shopping-cart me-2"></i>
                Résumé de la livraison
            </h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Commande associée :</strong></p>
                    <a href="{{ route('mobile.dashboard.orders.show', $orderDeliverie->order->token) }}" class="text-decoration-none">
                        <span class="badge bg-primary">#{{ $orderDeliverie->order->token }}</span>
                    </a>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Type de livraison :</strong></p>
                    @if($orderDeliverie->delivery_type === 'home')
                        <span class="badge bg-info">
                            <i class="fa fa-home me-1"></i>
                            Livraison à domicile
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            <i class="fa fa-building me-1"></i>
                            Retrait en personne
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <p class="mb-1"><strong>Montant total :</strong></p>
                    <span class="text-primary fw-bold">{{ number_format($product_amount_total, 0, ',', ' ') }} FCFA</span>
                </div>
                @if($amountAlreadyPaid > 0)
                <div class="col-md-4">
                    <p class="mb-1"><strong>Montant payé :</strong></p>
                    <span class="text-success fw-bold">{{ number_format($amountAlreadyPaid, 0, ',', ' ') }} FCFA</span>
                </div>
                @endif
                @if($deliveryAmountPaid > 0)
                <div class="col-md-4">
                    <p class="mb-1"><strong>Frais de livraison :</strong></p>
                    <span class="text-info fw-bold">{{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</span>
                </div>
                @endif
            </div>

            @if($orderDeliverie->order->paid_at)
            <div class="row mt-3">
                <div class="col-12">
                    <div class="alert alert-light border mb-0">
                        <i class="fa fa-calendar-check text-success me-2"></i>
                        <strong>Payé le :</strong> {{ \Carbon\Carbon::parse($orderDeliverie->order->paid_at)->format('d/m/Y à H:i') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Liste des produits -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fa fa-list me-2"></i>
                Produits de cette livraison
            </h6>
        </div>
        <div class="card-body">
            @if($product_to_be_delivereds && count($product_to_be_delivereds) > 0)
                @foreach($product_to_be_delivereds as $item)
                <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">
                            {{ $item['productData']['name'] }}
                            @if(isset($item['productData']['is_perishable']) && $item['productData']['is_perishable'] == 1)
                                <span class="badge bg-warning text-dark ms-1">
                                    <i class="fa fa-leaf me-1"></i>
                                    Périssable
                                </span>
                            @endif
                        </h6>
                        <div class="text-muted small">
                            <span><i class="fa fa-boxes me-1"></i>Quantité : {{ $item['quantity'] }}</span>
                            <span class="ms-3"><i class="fa fa-tag me-1"></i>{{ number_format($item['productData']['sale_price'], 0, ',', ' ') }} FCFA/unité</span>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="fw-bold text-primary fs-6">{{ number_format($item['subtotal'], 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
                @endforeach
                
                <!-- Total -->
                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Total de la livraison :</h6>
                        <h5 class="mb-0 text-primary">{{ number_format($product_amount_total, 0, ',', ' ') }} FCFA</h5>
                    </div>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fa fa-shopping-cart fa-2x text-muted mb-3"></i>
                    <p class="text-muted">Aucun produit trouvé dans cette livraison.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Actions -->
    <div class="card">
        <div class="card-body">
            <div class="d-grid gap-2">
                <form id="delete-form-{{$orderDeliverie->token}}" action="{{ route('mobile.dashboard.orderDeliveries.cancel.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="order_deliverie_token" value="{{ $orderDeliverie->token }}" required>
                    @error('order_deliverie_token') 
                        <div class="alert alert-danger small mb-3">{{ $message }}</div> 
                    @enderror
                    
                    @if($orderDeliverie->order_status === 'pending')
                        {{-- Bouton pour statut "pending" --}}
                        @php
                            $confirmMessage = "✅ ANNULATION SANS PÉNALITÉ\n\n";
                            $confirmMessage .= "Cette action va :\n";
                            $confirmMessage .= "✓ Annuler complètement votre commande\n";
                            if($totalPaid > 0) {
                                $confirmMessage .= "✓ Vous rembourser " . number_format($totalPaid, 0, ',', ' ') . " FCFA\n";
                                if($amountAlreadyPaid > 0) {
                                    $confirmMessage .= "  • Montant commande : " . number_format($amountAlreadyPaid, 0, ',', ' ') . " FCFA\n";
                                }
                                if($deliveryAmountPaid > 0) {
                                    $confirmMessage .= "  • Frais de livraison : " . number_format($deliveryAmountPaid, 0, ',', ' ') . " FCFA\n";
                                }
                                $confirmMessage .= "\n💳 Mode de remboursement : Crédit actif\n";
                            }
                            $confirmMessage .= "\nÊtes-vous sûr de vouloir continuer ?";
                        @endphp
                        
                        <button type="button" class="btn btn-warning btn-lg w-100 mb-2" 
                            onclick="confirmDelete('{{$orderDeliverie->token}}', `{{ $confirmMessage }}`)"
                            >
                            <i class="fa fa-times-circle me-2"></i>
                            Oui, annuler ma commande (sans pénalité)
                        </button>
                        
                        @if($totalPaid > 0)
                        <small class="d-block text-center text-success mb-3">
                            <i class="fa fa-check-circle me-1"></i>
                            Remboursement intégral : {{ number_format($totalPaid, 0, ',', ' ') }} FCFA
                        </small>
                        @endif
                    @else
                        {{-- Bouton pour statut différent de "pending" --}}
                        @php
                            $confirmMessage = "⚠️ ATTENTION - ANNULATION AVEC PÉNALITÉS ⚠️\n\n";
                            
                            $confirmMessage .= "💰 MONTANTS PAYÉS :\n";
                            if($amountAlreadyPaid > 0) {
                                $confirmMessage .= "  • Commande : " . number_format($amountAlreadyPaid, 0, ',', ' ') . " FCFA\n";
                            }
                            if($deliveryAmountPaid > 0) {
                                $confirmMessage .= "  • Livraison : " . number_format($deliveryAmountPaid, 0, ',', ' ') . " FCFA\n";
                            }
                            $confirmMessage .= "  Total : " . number_format($totalPaid, 0, ',', ' ') . " FCFA\n\n";
                            
                            $confirmMessage .= "❌ FRAIS NON REMBOURSABLES :\n";
                            if($deliveryAmountPaid > 0) {
                                $confirmMessage .= "  • Frais de livraison : -" . number_format($deliveryAmountPaid, 0, ',', ' ') . " FCFA\n";
                            }
                            
                            $confirmMessage .= "\n💸 RETENUES APPLIQUÉES :\n";
                            if($hasPerishableProducts) {
                                $confirmMessage .= "  • Produits périssables : -" . number_format($perishableCost, 0, ',', ' ') . " FCFA\n";
                            }
                            $confirmMessage .= "  • Pénalité 10% : -" . number_format($penaltyAmount, 0, ',', ' ') . " FCFA\n";
                            $confirmMessage .= "  Total retenu : -" . number_format($totalDeductions, 0, ',', ' ') . " FCFA\n\n";
                            
                            $confirmMessage .= "💳 REMBOURSEMENT NET :\n";
                            $confirmMessage .= "  " . number_format($netRefund, 0, ',', ' ') . " FCFA\n\n";
                            
                            $confirmMessage .= "📊 BILAN : Vous perdez " . number_format($totalLoss, 0, ',', ' ') . " FCFA au total\n\n";
                            
                            $confirmMessage .= "Êtes-vous vraiment sûr de vouloir continuer ?";
                        @endphp
                        
                        <button type="button" class="btn btn-danger btn-lg w-100 mb-2" 
                            onclick="confirmDelete('{{$orderDeliverie->token}}', `{{ $confirmMessage }}`)"
                            >
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            Oui, annuler définitivement (avec pénalités)
                        </button>
                        
                        <small class="d-block text-center mb-3">
                            @if($netRefund > 0)
                                <span class="text-warning">
                                    <i class="fa fa-info-circle me-1"></i>
                                    Remboursement : {{ number_format($netRefund, 0, ',', ' ') }} FCFA • Perte : {{ number_format($totalLoss, 0, ',', ' ') }} FCFA
                                </span>
                            @else
                                <span class="text-danger">
                                    <i class="fa fa-exclamation-triangle me-1"></i>
                                    Aucun remboursement • Perte totale : {{ number_format($totalLoss, 0, ',', ' ') }} FCFA
                                </span>
                            @endif
                        </small>
                    @endif
                </form>
                
                <a href="{{ route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token) }}" class="btn btn-secondary btn-lg">
                    <i class="fa fa-arrow-left me-1"></i>
                    Retour aux détails de la livraison
                </a>
            </div>
        </div>
    </div>
</div>