@extends('mobile/layouts/app')

@section('title')
    dashboard/transactions/index
@endsection

@section('content')

    <h4>Liste des transactions liées à ma commande #_{{ $order->token }}</h4>

        <!-- Informations sur la commande -->
        @include('mobile/layouts/includes/dashboard/transactions/order-summary')

    @if($order->payment_status !== 'paid')
        <a href="{{ route('mobile.dashboard.transactions.create', $order->token) }}" class="dz-add-box mb-3">
            <i class="fi fi-rr-add me-2"></i>
            <span>Effectuer un paiement</span>
            <i class="feather icon-chevron-right"></i>
        </a>
    @endif

    <!-- Liste des transactions -->
    <div class="mb-4">
        <h5 class="#">Historique des transactions</h5>
        @if($transactions->count() > 0)
        <div class="#">
            <div class="table-responsive text-nowrap">
                <table id="example" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Auteur</th>
                            <th>Montant</th>
                            <th>Commande</th>
                            <th>Méthode</th>
                            <th>Type</th>
                            <th>Numéro</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody class="#">
                        @foreach($transactions as $transaction)
                        <tr>
                            <td>
                                {{ $transaction->user->fullname ? $transaction->user->fullname : $transaction->order->fullname }}
                            </td>
                            <td>
                                <strong class="text-primary">
                                    {{ $transaction->amount }} FCFA
                                </strong>
                            </td>
                            <td><a href="{{ route('mobile.dashboard.orders.show', $transaction->order->token) }}">#_{{ $transaction->order->token }}</a></td>
                            <td>
                                <div class="align-items-center">
                                    @if($transaction->paymentMethod)
                                        <i class="feather icon-credit-card me-2"></i>
                                        <span>{{ $transaction->paymentMethod->name }}</span>
                                    @else
                                        <span class="text-muted">Non définie</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-dark">{{ $transaction->transaction_type }}</span>
                            </td>
                            <td>
                                @if($transaction->transaction_number)
                                    <span class="badge bg-light text-dark">{{ $transaction->transaction_number }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="align-items-center">
                                    <small>{{ mb_convert_case(\Carbon\Carbon::parse($transaction->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $transaction->etat ? 'success' : 'danger' }}">
                                    {{ $transaction->etat ? 'Succès' : 'Échec' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="1" class="text-end"><strong>Total :</strong></td>
                            <td>
                                <strong>
                                    {{ $transactions->sum('amount') }} FCFA
                                </strong>
                            </td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @else
            <div class="card text-center py-4">
                <div class="card-body">
                    <i class="feather icon-credit-card display-4 mb-3"></i>
                    <p class="">Aucune transaction effectuée</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Bouton retour -->
    <div class="mb-4">
        <a href="{{ route('mobile.dashboard.orders.show', $order->token) }}" class="btn btn-outline-primary" style="text-transform: none;">
            <i class="feather icon-arrow-left me-2"></i>
            Retour à la commande
        </a>
    </div>

@endsection