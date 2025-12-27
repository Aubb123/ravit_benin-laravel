@extends('mobile/layouts/app')

@section('title', 'Espace Partenaire')

@section('content')

    <div class="#">
        @include('mobile/layouts/includes/dashboard/affiliates/solde-generate')
    </div>

    <!-- Liste des affiliées -->
    <div class="mb-4">
        <h5 class="#">Mon équipe</h5>
        @if($affiliates->count() > 0)
        <div class="#">
            <div class="table-responsive text-nowrap">
                <table id="example" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Montant</th>
                            <th>Compte</th>
                            <th>Date inscription</th>
                        </tr>
                    </thead>
                    <tbody class="#">
                        @foreach($affiliates as $affiliate)
                        <tr>
                            <td>
                                <strong class="text-primary">
                                    {{ $affiliate->fullname ? $affiliate->fullname : 'Pas de nom' }}
                                </strong>
                            </td>
                            <td>
                                {{ $affiliate->orders()->where('payment_status', 'paid')->sum('amount_paid') }} FCFA
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $affiliate->etat ? 'bg-success' : 'bg-danger' }}">
                                    {{ $affiliate->etat ? 'Actif' : 'Compte bloqué' }}
                                </span>
                            </td>
                            <td>
                                {{ mb_convert_case(\Carbon\Carbon::parse($affiliate->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}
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
                    <p class="">Aucun affilié trouvé</p>
                </div>
            </div>
        @endif

    </div>

@endsection