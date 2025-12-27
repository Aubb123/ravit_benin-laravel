@extends('mobile/layouts/app')

@section('title')
    Mes Bénéfices d’affiliation
@endsection

@section('content')

<div class="account-section">
    <div class="container">
        {{-- Titre principal --}}
        <div class="section-title text-center mb-4">
            <h4>Mes Bénéfices d’Affiliation</h4>
            <p>Liste de tous vos gains générés par vos filleuls.</p>
        </div>

        {{-- Carte récapitulative du total des bénéfices --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-body text-center">
                <h5 class="mb-2">Total des bénéfices</h5>
                <h3 class="text-success fw-bold">{{ number_format($total_benefits, 2, ',', ' ') }} F CFA</h3>
            </div>
        </div>

        {{-- Tableau des revenus d’affiliation --}}
        <div class="table-responsive text-nowrap">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>#</th>
                        <th>Filleul</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        {{--<th>Utilisation</th>--}}
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($incomes as $index => $income)
                        <tr class="text-center">
                            {{-- Numéro de ligne --}}
                            <td>{{ $index + 1 }}</td>

                            {{-- Nom du filleul (relation avec User) --}}
                            <td>
                                {{ $income->user->fullname ?? 'Utilisateur supprimé' }}
                            </td>

                            {{-- Montant du gain --}}
                            <td class="fw-semibold text-success">
                                {{ $income->earnings }} FCFA
                            </td>

                            @php

                                // Récupérer la première livraison de la commande associée
                                $orderDelivery = $income->order->orderDeliveries->first();

                            @endphp

                            {{-- Statut du revenu --}}
                            <td>
                                @if($income->statut)

                                    @if($orderDelivery && $orderDelivery->order_status === 'delivered')
                                        <span class="badge bg-success">Disponible</span>
                                    @else
                                        <span class="badge bg-warning">Bientôt disponible</span>
                                    @endif

                                @else
                                    <span class="badge bg-danger">Annulé</span>
                                @endif
                            </td>

                            {{-- Utilisation du revenu --}}
                            {{--<td>
                                @if($income->is_used)
                                    <span class="badge bg-success">Utilisé</span>
                                @else
                                    <span class="badge bg-info">Pas utilisé</span>
                                @endif
                            </td>--}}

                            {{-- Date de création --}}
                            <td>{{ $income->created_at->format('d/m/Y H:i') }}</td>

                            {{-- Action --}}
                            <td>
                                @if($income->is_used)
                                    <strong class="p-1 bg-success" disabled>
                                        Déjà utilisé
                                    </strong>
                                @else
                                    @if($orderDelivery && $orderDelivery->order_status === 'delivered')
                                        <form method="POST" action="{{ route('mobile.dashboard.affiliates.use-income', $income->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning">
                                                Récupérer
                                            </button>
                                        </form>
                                    @else
                                        <strong class="p-1 bg-secondary" disabled>
                                            Indisponible
                                        </strong>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        {{-- Si aucun revenu n’est trouvé --}}
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Aucun bénéfice d’affiliation enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
