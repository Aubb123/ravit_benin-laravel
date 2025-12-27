@extends('mobile/layouts/app')

@section('title')
    Gestion des points
@endsection

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-12">
            
            <!-- En-tête avec solde de points -->
            <div class="card border-0 shadow-lg mb-4 bg-primary text-white">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                            <i class="bi bi-star-fill text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <div>
                            <p class="mb-1 text-white-50 fw-medium">Mes points de récompense</p>
                            <h2 class="mb-0 fw-bold display-5">{{ number_format($user->reward_points, 0, ',', ' ') }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 'équivalent d'un point' -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h4 class="card-title mb-4">
                        <i class="bi bi-info-circle text-info me-2"></i>
                        Équivalent d'un point   
                    </h4>
                    <p class="mb-0">
                        Chaque point de récompense équivaut à <strong class="text-primary fw-bold">{{ number_format($point_value_fcfa, 0, ',', ' ') }} FCFA</strong>.
                        Vous pouvez convertir vos points sur votre <b class="text-success fw-bold">solde principal</b> pour effectuer des achats ou des paiements sur notre plateforme.
                    </p>
                </div>
            </div>

            <!-- Section d'échange de points -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h4 class="card-title mb-4">
                        <i class="bi bi-arrow-left-right text-primary me-2"></i>
                        Échanger mes points
                    </h4>

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($user->reward_points > 0)
                        <form action="{{ route('mobile.dashboard.rewards-point.redeem') }}" method="POST">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="points" class="form-label fw-semibold">
                                    <i class="bi bi-coin text-warning me-1"></i>
                                    Nombre de points à échanger
                                </label>
                                <div class="input-group input-group-lg">
                                    <input type="number" name="points_to_redeem" id="points" class="form-control" min="1" max="{{ $user->reward_points }}" placeholder="Ex: 100" required >
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-star-fill text-warning"></i>
                                    </span>
                                </div>
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>
                                    @error('points_to_redeem') <span class="text-danger">{{ $message }}</span> <br> @enderror
                                    Maximum: <strong>{{ number_format($user->reward_points, 0, ',', ' ') }} points</strong>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-arrow-repeat me-2"></i>
                                    Échanger mes points
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-info d-flex align-items-start" role="alert">
                            <i class="bi bi-info-circle-fill me-2 mt-1"></i>
                            <div>
                                <strong>Aucun point disponible</strong><br>
                                <small>Vous n'avez pas encore de points à échanger. Continuez à utiliser notre service pour en accumuler !</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Section informative -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-lightbulb-fill text-warning me-2"></i>
                        Comment gagner des points ?
                    </h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item border-0 px-0">
                            <i class="bi bi-cart-check-fill text-success me-2"></i>
                            Effectuez des achats sur la plateforme
                        </li>
                        <li class="list-group-item border-0 px-0">
                            <i class="bi bi-people-fill text-primary me-2"></i>
                            Parrainez vos amis
                        </li>
                        <li class="list-group-item border-0 px-0">
                            <i class="bi bi-person-check-fill text-info me-2"></i>
                            Complétez votre profil
                        </li>
                        <li class="list-group-item border-0 px-0">
                            <i class="bi bi-calendar-event-fill text-danger me-2"></i>
                            Participez à nos événements
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Section historique des points -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-clock-history text-info me-2"></i>
                        Historique des points
                        <span class="badge bg-gradient-primary ms-2">
                            Dernières {{ $historie_points->count() }} transactions
                        </span>
                    </h5>
                    
                    @if($historie_points->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($historie_points as $history)
                                <div class="list-group-item border-0 px-0 py-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                @if($history->type === 'conversion')
                                                    <span class="badge bg-danger me-2">
                                                        <i class="bi bi-arrow-down-circle me-1"></i>
                                                        Conversion
                                                    </span>
                                                @else
                                                    <span class="badge bg-success me-2">
                                                        <i class="bi bi-arrow-up-circle me-1"></i>
                                                        Réception
                                                    </span>
                                                @endif
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ $history->created_at->format('d/m/Y à H:i') }}
                                                </small>
                                            </div>
                                            
                                            <div class="mb-1">
                                                <strong class="text-dark">
                                                    @if($history->type === 'conversion')
                                                        -{{ number_format($history->points, 0, ',', ' ') }} points
                                                    @else
                                                        +{{ number_format($history->points, 0, ',', ' ') }} points
                                                    @endif
                                                </strong>
                                            </div>
                                            
                                            @if($history->amount_fcfa)
                                                <div class="text-muted small">
                                                    <i class="bi bi-currency-exchange me-1"></i>
                                                    Montant: <strong>{{ number_format($history->amount_fcfa, 0, ',', ' ') }} FCFA</strong>
                                                </div>
                                            @endif
                                            
                                            @if($history->conversion_rate)
                                                <div class="text-muted small">
                                                    <i class="bi bi-percent me-1"></i>
                                                    Taux: {{ number_format($history->conversion_rate, 0, ',', ' ') }} FCFA/point
                                                </div>
                                            @endif
                                            
                                            <div class="text-muted small mt-1">
                                                <i class="bi bi-hash me-1"></i>
                                                <code class="text-muted">{{ $history->token }}</code>
                                            </div>
                                        </div>
                                        
                                        <div class="ms-3 text-end">
                                            @if($history->type === 'conversion')
                                                <i class="bi bi-dash-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                            @else
                                                <i class="bi bi-plus-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if(!$loop->last)
                                    <hr class="my-0">
                                @endif
                            @endforeach
                        </div>
                        
                    @else
                        <div class="alert alert-light d-flex align-items-center mb-0" role="alert">
                            <i class="bi bi-inbox me-2 text-muted"></i>
                            <div class="text-muted">
                                Aucun historique disponible pour le moment.
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }
    
    .card {
        transition: transform 0.2s ease-in-out;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    @media (max-width: 576px) {
        .display-5 {
            font-size: 2rem;
        }
    }
</style>
@endsection