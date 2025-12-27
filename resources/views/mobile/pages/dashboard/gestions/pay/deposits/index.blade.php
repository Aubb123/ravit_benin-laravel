@extends('mobile/layouts/app')

@section('title')
    dashboard/gestions/pay/deposits
@endsection

@section('content')

    <h4>Gestion solde</h4>

    @include('mobile/layouts/includes/dashboard/gestions/pay/box-pay')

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
                                <span class="badge bg-{{ $deposit->transaction_status === 'approved' ? 'success' : 'danger' }}">
                                    {{ ucfirst($deposit->transaction_status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('mobile.deposits.pay.show', $deposit->token) }}" class="text-primary">
                                    Détails
                                </a>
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

        <a href="{{ route('mobile.deposits.pay.create') }}" class="dz-add-box">
            <i class="fi fi-rr-add me-2"></i>
            <span>Éffectué un dépôt</span>
            <i class="feather icon-chevron-right"></i>
        </a>

    </div>

@endsection