@extends('mobile/layouts/app')

@section('title')
    FAQ - Questions Fréquentes
@endsection

@section('content')
    <div class="container-fluid px-3">
        
        <!-- En-tête de la page FAQ -->
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">Questions Fréquentes</h2>
            <p class="text-muted">Trouvez rapidement les réponses à vos questions les plus courantes</p>
        </div>

        <!-- Barre de recherche -->
        <div class="mb-4">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="icon feather icon-search"></i>
                </span>
                <input type="text" class="form-control" id="searchFaq" placeholder="Rechercher dans les FAQ...">
            </div>
        </div>

        <!-- Accordéon FAQ -->
        <div class="accordion dz-accordion style-2" id="accordionFaq1">
            @forelse($faqs as $index => $faq)
                <div class="accordion-item faq-item" data-search="{{ strtolower($faq->title . ' ' . $faq->description) }}">
                    <h2 class="accordion-header" id="heading{{ $faq->token }}">
                        <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $faq->token }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $faq->token }}">
                            <i class="icon feather icon-help-circle me-2 text-primary"></i>
                            {{ $faq->title }}
                        </button>
                    </h2>
                    <div id="collapse{{ $faq->token }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="heading{{ $faq->token }}" data-bs-parent="#accordionFaq1">
                        <div class="accordion-body">
                            <p class="m-0">{{ $faq->description }}</p>
                            @if($faq->updated_at)
                                <small class="text-muted d-block mt-2">
                                    <i class="icon feather icon-clock me-1"></i>
                                    Mis à jour le {{ $faq->updated_at->format('d/m/Y') }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="icon feather icon-help-circle text-muted mb-3" style="font-size: 3rem;"></i>
                    <h5 class="text-muted">Aucune FAQ disponible</h5>
                    <p class="text-muted">Les questions fréquentes seront bientôt disponibles.</p>
                </div>
            @endforelse
        </div>

        <!-- Message quand aucun résultat trouvé -->
        <div id="noResults" class="text-center py-5" style="display: none;">
            <i class="icon feather icon-search text-muted mb-3" style="font-size: 3rem;"></i>
            <h5 class="text-muted">Aucun résultat trouvé</h5>
            <p class="text-muted">Essayez avec d'autres mots-clés ou contactez-nous directement.</p>
        </div>

        <!-- Section "Pas de réponse trouvée" -->
        <div class="mt-5">
            <div class="card border-0 bg-light">
                <div class="card-body text-center py-4">
                    <i class="icon feather icon-message-circle text-primary mb-3" style="font-size: 2.5rem;"></i>
                    <h5 class="fw-bold">Vous ne trouvez pas votre réponse ?</h5>
                    <p class="text-muted mb-4">
                        Notre équipe support est là pour vous aider !<br>
                        Contactez-nous et nous vous répondrons rapidement.
                    </p>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ route('mobile.contacts.index') }}" class="btn btn-primary btn-lg">
                            <i class="icon feather icon-send me-2"></i>
                            Nous contacter
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques FAQ (optionnel) -->
        <div class="mt-4">
            <div class="row text-center">
                <div class="col-6">
                    <div class="card border-0 bg-primary text-white">
                        <div class="card-body py-3">
                            <h4 class="fw-bold mb-0">{{ $faqs->count() }}</h4>
                            <small>Questions disponibles</small>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 bg-success text-white">
                        <div class="card-body py-3">
                            <h4 class="fw-bold mb-0">24h</h4>
                            <small>Temps de réponse</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour la recherche et interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchFaq');
            const faqItems = document.querySelectorAll('.faq-item');
            const noResults = document.getElementById('noResults');
            const accordion = document.getElementById('accordionFaq1');

            // Fonction de recherche
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                let hasResults = false;

                faqItems.forEach(item => {
                    const searchData = item.getAttribute('data-search');
                    
                    if (searchData.includes(searchTerm)) {
                        item.style.display = 'block';
                        hasResults = true;
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Afficher/masquer le message "aucun résultat"
                if (hasResults || searchTerm === '') {
                    noResults.style.display = 'none';
                    accordion.style.display = 'block';
                } else {
                    noResults.style.display = 'block';
                    accordion.style.display = 'none';
                }
            });

            // Effacer la recherche quand on clique sur une question
            faqItems.forEach(item => {
                const button = item.querySelector('.accordion-button');
                button.addEventListener('click', function() {
                    // Optionnel: effacer la recherche quand on clique sur une question
                    // searchInput.value = '';
                });
            });
        });

    </script>
@endsection