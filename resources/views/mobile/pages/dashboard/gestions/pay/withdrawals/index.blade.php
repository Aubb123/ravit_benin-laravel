@extends('mobile/layouts/app')

@section('title')
    dashboard/gestions/pay/withdrawals
@endsection

@section('content')

    <h4>Gestion solde</h4>

    @include('mobile/layouts/includes/dashboard/gestions/pay/box-pay')

    <!-- Liste des retraits -->
    <div class="mb-4">
        
        <h5 class="mb-3">Mes retraits récents</h5>

                
        <a href="{{ route('mobile.withdrawals.pay.create') }}" class="dz-add-box m-3">
            <i class="fi fi-rr-add me-2"></i>
            <span>Effectuer un retrait</span>
            <i class="feather icon-chevron-right"></i>
        </a>
        

        @if($withdrawals->count() > 0)
            <div class="table-responsive text-nowrap">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Montant</th>
                            <th>Téléphone</th>
                            <th>Méthode</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($withdrawals as $withdrawal)
                        <tr>
                            <td>
                                <strong class="text-primary">
                                    {{ $withdrawal->amount }} FCFA
                                </strong>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="feather icon-phone me-2 text-muted"></i>
                                    <span>{{ $withdrawal->number_phone }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="feather icon-credit-card me-2 text-muted"></i>
                                    <span>{{ $withdrawal->payment_method->name }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="feather icon-calendar me-2 text-muted"></i>
                                    <small>{{ mb_convert_case(\Carbon\Carbon::parse($withdrawal->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ 
                                    $withdrawal->status === 'processing_completed' ? 'success' : 
                                    ($withdrawal->status === 'accept' ? 'warning' : 
                                    ($withdrawal->status === 'rejected' ? 'danger' : 'info')) 
                                }}">
                                    @if($withdrawal->status === 'send')
                                        Envoyé
                                    @elseif($withdrawal->status === 'accept')
                                        Accepté
                                    @elseif($withdrawal->status === 'rejected')
                                        Rejeté
                                    @elseif($withdrawal->status === 'processing_completed')
                                        Terminé
                                    @else
                                        {{ ucfirst($withdrawal->status) }}
                                    @endif
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('mobile.withdrawals.pay.show', $withdrawal->token) }}" class="text-primary">
                                    <i class="feather icon-eye me-1"></i>
                                    Détails
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="card text-center py-4">
                <div class="card-body">
                    <i class="feather icon-credit-card display-4 text-muted mb-3"></i>
                    <p class="text-muted">Aucun retrait effectué</p>
                </div>
            </div>
        @endif

        
    </div>

@endsection