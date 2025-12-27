@extends('mobile/layouts/app')

@section('title')
    Devenir fournisseur
@endsection

@section('content')
    <div class="account-section">
        <!-- En-tête -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Devenir fournisseur</h4>
                <p class="text-muted mb-0">Suivez l'état de vos demandes marchands</p>
            </div>
            <a href="{{ route('mobile.become.merchant.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Nouvelle demande
            </a>
        </div>

        <!-- Liste des demandes -->
        @if($merchantApplications->count() > 0)
            <div class="row">
                @foreach($merchantApplications as $merchantApplication)
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <!-- En-tête avec nom et statut -->
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="card-title text-primary mb-1">{{ $merchantApplication->business_name }}</h5>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($merchantApplication->created_at)->format('d/m/Y à H:i') }}
                                        </small>
                                    </div>
                                    <div>

                                     @php
                                        $statusConfig = [
                                            'pending' => ['icon' => 'clock', 'color' => 'warning', 'text' => 'En attente'],
                                            'approved' => ['icon' => 'check-circle', 'color' => 'success', 'text' => 'Approuvée'],
                                            'rejected' => ['icon' => 'times-circle', 'color' => 'danger', 'text' => 'Rejetée'],
                                        ];
                                        $config = $statusConfig[$merchantApplication->status] ?? $statusConfig['pending'];
                                    @endphp

                                       
                                    <span class="badge bg-{{ $config['color'] }}">{{ $config['text'] }}</span>
                                        

                                    </div>
                                </div>
                                
                                <!-- Informations contact -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Contact</small>
                                        <p class="mb-1"><i class="fas fa-user text-primary me-2"></i>{{ $merchantApplication->first_name }} {{ $merchantApplication->last_name }}</p>
                                        <p class="mb-1"><i class="fas fa-phone text-success me-2"></i>{{ $merchantApplication->phone }}</p>
                                        <p class="mb-0 small text-truncate"><i class="fas fa-envelope text-info me-2"></i>{{ $merchantApplication->email }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-0"><i class="fas fa-box text-warning me-2"></i>{{ count($merchantApplication->products ?? []) }} produit(s)</p>
                                        @if($merchantApplication->years_experience)
                                        <p class="mb-0 small"><i class="fas fa-star text-info me-2"></i>{{ $merchantApplication->years_experience }} d'expérience</p>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Actions -->
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('mobile.become.merchant.show', $merchantApplication->token) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i>Voir Détails
                                    </a>
                                    <form id="delete-form-{{$merchantApplication->token}}" action="{{ route('mobile.become.merchant.destroy', $merchantApplication->token) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete('{{$merchantApplication->token}}', 'Êtes-vous sûr de vouloir supprimer cette demande ? Cette action est irréversible.');">
                                            <i class="fas fa-trash me-1"></i>Supprimer
                                        </button>
                                    </form>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            @if(method_exists($merchantApplications, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $merchantApplications->appends(request()->input())->links('vendor.pagination.bootstrap-4') }}
                </div>
            @endif
            
        @else
            <!-- État vide -->
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-inbox fa-4x text-muted"></i>
                </div>
                <h5 class="text-muted mb-3">Aucune demande trouvée</h5>
                <p class="text-muted mb-4">
                    Vous n'avez encore soumis aucune demande marchand.<br>
                    Créez votre première demande pour commencer à vendre vos produits.
                </p>
                <a href="{{ route('mobile.become.merchant.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Créer ma première demande
                </a>
            </div>
        @endif
    </div>
    
    <script>
        // Fonction pour filtrer les demandes
        function filterApplications(select, type) {
            const url = new URL(window.location.href);
            
            if (select.value) {
                url.searchParams.set(type, select.value);
            } else {
                url.searchParams.delete(type);
            }
            
            window.location.href = url.toString();
        }

        // Fonction pour annuler une demande
        function cancelApplication(applicationId) {
            if (confirm('Êtes-vous sûr de vouloir annuler cette demande ? Cette action est irréversible.')) {
                fetch(`/mobile/become-merchant/${applicationId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Erreur lors de l\'annulation de la demande');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors de l\'annulation de la demande');
                });
            }
        }
    </script>
@endsection