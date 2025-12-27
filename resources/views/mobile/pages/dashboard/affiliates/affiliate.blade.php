@extends('mobile/layouts/app')

@section('title')
    Devenir partenaire
@endsection

@section('content')
    <!-- Titre principal -->
    <div class="text-center">
        <h1 class="display-5 fw-bold text-primary">Devenez Partenaire</h1>
        <p class="lead text-muted mt-3">
            Générez des revenus passifs, recevez des récompenses, et suivez l'évolution de votre équipe avec le programme de partenariat RaviT.
        </p>
    </div>

    <!-- Les avantages du partenariat -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-cash-coin fs-1 text-success"></i>
                    </div>
                    <h5 class="card-title fw-semibold">Revenus passifs</h5>
                    <p class="card-text text-muted">Recevez 0,5% sur chaque marge de chaque commande réalisée par les membres que vous avez invités.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-gift fs-1 text-info"></i>
                    </div>
                    <h5 class="card-title fw-semibold">Récompenses en nature</h5>
                    <p class="card-text text-muted">Obtenez des récompenses comme une moto, un smartphone ou un ordinateur selon vos performances.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-graph-up-arrow fs-1 text-warning"></i>
                    </div>
                    <h5 class="card-title fw-semibold">Suivi des performances</h5>
                    <p class="card-text text-muted">Analysez la croissance de votre équipe et vos gains en temps réel via votre tableau de bord.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to action -->
    <div class="text-center mt-4">
        <a href="{{ route('mobile.dashboard.affiliates.become-an') }}" class="btn btn-primary btn-lg px-4 py-2">
            Devenir partenaire
        </a>
    </div>
@endsection
