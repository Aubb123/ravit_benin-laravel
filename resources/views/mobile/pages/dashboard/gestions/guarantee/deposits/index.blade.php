@extends('mobile/layouts/app')

@section('title')
    dashboard/gestions/guarantee/deposits
@endsection

@section('content')

    <h4>Gestion crédit actif</h4>

    @include('mobile/layouts/includes/dashboard/gestions/guarantee/box-guarantee')

    <!-- Liste des dépôts -->
    <div class="mb-4">
        <h5 class="#">Mes dépôts récents</h5>
        @if($deposits->count() > 0)
        <div class="#">
            <div class="table-responsive text-nowrap">
                <table id="example" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Montant</th>
                            <th>Téléphone</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="#">
                        @foreach($deposits as $deposit)
                        <tr>
                            <td>
                                <strong class="text-primary">
                                    {{ $deposit->amount }} FCFA
                                </strong>
                            </td>
                            <td>
                                <div class="align-items-center">
                                    <i class="feather icon-phone me-2 "></i>
                                    <span>{{ $deposit->number_phone }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="align-items-center">
                                    <small>{{ mb_convert_case(\Carbon\Carbon::parse($deposit->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</small>
                                </div>
                            </td>
                            <td>
                                @if($deposit->transaction_status == 'approved' || $deposit->transaction_status == 'SUCCESSFUL')
                                    <i class="feather icon-check-circle text-success me-1"></i>
                                    <span class="badge bg-success">
                                        {{ ucfirst($deposit->transaction_status) }}
                                    </span>
                                @elseif($deposit->transaction_status == 'pending' || $deposit->transaction_status == 'PENDING')
                                    <i class="feather icon-clock text-warning me-1"></i>
                                    <span class="badge bg-warning">
                                        {{ ucfirst($deposit->transaction_status) }}
                                    </span>
                                @else
                                    <i class="feather icon-x-circle text-danger me-1"></i>
                                    <span class="badge bg-danger">
                                        {{ ucfirst($deposit->transaction_status) }}
                                    </span>
                                @endif
                            <td>
                                <a href="{{ route('mobile.deposits.guarantee.show', $deposit->token) }}" class="m-1 btn-sm btn-outline-primary">
                                    Détails
                                </a>

                                @if($deposit->transaction_status === 'pending' || $deposit->transaction_status === 'PENDING')

                                    @if($deposit->payment_method_id === 3) {{-- MTN MOBILE MONEY --}}
                                        <a href="{{ route('mobile.deposits.guarantee.checkMtn', $deposit->token) }}" class="m-1 btn-sm btn-secondary">
                                            Vérifier la transaction
                                        </a>
                                    @endif
                                    
                                    @if($deposit->payment_method_id === 4) {{-- Feda pay --}}
                                        <a href="{{ route('mobile.deposits.guarantee.callback', $deposit->token) }}" class="m-1 btn-sm btn-secondary">
                                            Vérifier la transaction
                                        </a>
                                    @endif

                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
            <div class="card text-center py-4">
                <div class="card-body">
                    <i class="feather icon-credit-card display-4  mb-3"></i>
                    <p class="">Aucun dépôt effectué</p>
                </div>
            </div>
        @endif

        <a href="{{ route('mobile.deposits.guarantee.create') }}" class="dz-add-box">
            <i class="fi fi-rr-add me-2"></i>
            <span>Recharger mon crédit actif</span>
            <i class="feather icon-chevron-right"></i>
        </a>

    </div>

@endsection