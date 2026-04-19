@extends('mobile/layouts/app')

@section('title')
    Profil - {{$user->fullname}}
@endsection

@section('content')
    <div class="container-fluid p-3">
        <!-- En-tête du profil -->
        <div class="card mb-3">
            <div class="card-body text-center bg-primary text-white">
                <div class="position-relative d-inline-block mb-3">
                    
                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; margin: 0 auto;">
                        <!-- <h3 class="mb-0">{{ substr($user->fullname, 0, 2) }}</h3> -->
                        <img style="height: 80px; width: 80px; border-radius: 50px;" src="{{ getImage($user->path_img) }}">
                    </div>

                    <span class="position-absolute bottom-0 end-0 badge rounded-pill {{ $user->etat ? 'bg-success' : 'bg-danger' }}">
                        {{ $user->etat ? 'Actif' : 'Inactif' }}
                    </span>
                </div>
                
                <h4 class="mb-1">{{ $user->fullname }}</h4>
                <p class="mb-2">{{ $user->email }}</p>
                <div class="d-flex justify-content-center gap-2">
                    <span class="badge bg-light text-dark">
                        {{ $user->role->label }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Informations personnelles -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Informations personnelles</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user text-primary me-2"></i>
                                <span>Nom complet</span>
                            </div>
                            <strong>{{ $user->fullname }}</strong>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-envelope text-primary me-2"></i>
                                <span>Email</span>
                            </div>
                            <strong>{{ $user->email }}</strong>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-phone text-primary me-2"></i>
                                <span>Téléphone</span>
                            </div>
                            <strong>{{ $user->phone }}</strong>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-venus-mars text-primary me-2"></i>
                                <span>Sexe</span>
                            </div>
                            <strong>{{ ucfirst($user->sexe) }}</strong>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar text-primary me-2"></i>
                                <span>Membre depuis</span>
                            </div>
                            <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <a href="{{ route('mobile.users.edit') }}" class="btn btn-primary m-1">Éditer</a>

                                <!-- Si l'utilisateur a une demande de suppression de compte en cours -->
                                @if($user->accountDeletionRequests()->whereIn('status', ['pending', 'approved'])->exists())
                                    <a href="{{ route('mobile.account_deletion_request.cancel') }}" class="btn btn-warning m-1" onclick="event.preventDefault(); document.getElementById('account-deletion-cancel-form').submit();">Annuler la demande de suppression</a>
                                    <form id="account-deletion-cancel-form" action="{{ route('mobile.account_deletion_request.cancel') }}" method="POST" class="d-none">
                                        @csrf
                                        @method('POST')
                                    </form>
                                @else
                                    <a href="#" class="btn btn-danger m-1" onclick="event.preventDefault(); document.getElementById('account-deletion-form').submit();">Demande de suppression de compte</a>
                                    <form id="account-deletion-form" action="{{ route('mobile.account_deletion_request.store') }}" method="POST" class="d-none">
                                        @csrf
                                        @method('POST')
                                    </form>
                                @endif
                                
                            </div>
                        </div>

                        <!-- Bouton de demande de suppression de compte -->
                        <div class="d-flex align-items-center mt-3">
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- Informations financières -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Informations financières</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <i class="fas fa-wallet text-success fs-3 mb-2"></i>
                                <h6 class="card-title">Solde</h6>
                                <h5 class="text-success">{{ $user->balance }} FCFA</h5>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <i class="fas fa-shield-halved text-info fs-3 mb-2"></i>
                                <h6 class="card-title">Caution</h6>
                                <h5 class="text-info">{{ $user->caution_balance }} FCFA</h5>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <i class="fas fa-exclamation-triangle text-danger fs-3 mb-2"></i>
                                <h6 class="card-title">Montant à payer</h6>
                                <h5 class="text-danger">{{ get_totalAmountDue()['unpaidOrders'] }} FCFA</h5>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <i class="fas fa-star text-warning fs-3 mb-2"></i>
                                <h6 class="card-title">Points de fidélité</h6>
                                <h5 class="text-warning">{{ $user->reward_points }} pts</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Code de parrainage -->
        @if($user->referral_code)
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Code de parrainage</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-gift text-primary fs-2 me-3"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-2">Votre code de parrainage</h6>
                        <div class="input-group">
                            <input type="text" class="form-control" value="{{ $user->referral_code }}" readonly>
                            <button class="btn btn-primary" type="button" onclick="copyReferralCode('{{ $user->referral_code }}')">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                        <small class="text-muted">Partagez ce code pour gagner des récompenses !</small>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Identifiants -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Identifiants</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-key text-primary me-2"></i>
                                <span>Token utilisateur</span>
                            </div>
                            <code class="bg-light p-1 rounded">{{ $user->token }}</code>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-hashtag text-primary me-2"></i>
                                <span>ID utilisateur</span>
                            </div>
                            <strong>#{{ $user->id }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyReferralCode(code) {
            navigator.clipboard.writeText(code).then(function() {

                var successMessage = "Succès !, code de parrainage copié ! ";

                Swal.fire({
                    title: '<span style="color: rgb(26, 121, 44);">' + 'Succès !' + '</span>',
                    html: '<span style="color: rgb(0, 0, 0);">' + successMessage + '</span>',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: 'rgb(26, 121, 44)',
                });

            }).catch(function(err) {
                
                var errorMessage = "Erreur lors de la copie";

                Swal.fire({
                    title: '<span style="color: rgb(255, 28, 28);">' + 'Erreur' + '</span>',
                    html: '<span style="color: rgb(0, 0, 0);">' + errorMessage + '</span>',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: 'rgb(255, 0, 0)',
                });

            });
        }

    </script>
@endsection