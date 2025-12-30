@extends('mobile/layouts/app')

@section('title')
    Packs - Index
@endsection

@section('content')
    <div class="main-area mb-3">
        <div class="swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <h6 class="filter-text text-primary font-w400">Nos packs alimentaires</h6>
                    
                    {{-- Barre de recherche --}}
                    <div class="search-section mb-4">
                        <div class="position-relative">
                            <input type="text" id="searchInput" class="form-control pe-5" placeholder="Rechercher un pack par nom..." autocomplete="off">
                            <i class="feather icon-search search-icon text-muted"></i>
                            <button type="button" id="clearSearch" class="btn-clear text-muted" style="display: none;">
                                <i class="feather icon-x"></i>
                            </button>
                        </div>
                        <div id="searchResults" class="mt-2" style="display: none;">
                            <small class="text-muted">
                                <span id="resultCount">0</span> résultat(s) trouvé(s)
                            </small>
                        </div>
                    </div>

                    <div class="row g-3" id="packsContainer">
                        @forelse($packs as $pack)
                        <div class="col-12 col-sm-6 pack-item" data-pack-name="{{ strtolower($pack->name) }}">
                            <div class="dz-card media-card">
                                <div class="dz-media">
                                    <a href="{{ route('mobile.packs.show', $pack->token) }}">
                                        <img src="{{ getImage(get_firstImg($pack)) }}" alt="">
                                    </a>
                                </div>
                                
                                <div class="dz-card-info">
                                    <h6 class="title">
                                        <a href="{{ route('mobile.packs.show', $pack->token) }}">{{ $pack->name }}</a>
                                    </h6>
                                    
                                    {{-- Description courte --}}
                                    <p class="description  mb-2">
                                        {!! Str::limit(strip_tags($pack->description), 75) !!}
                                    </p>
                                    
                                    {{-- Prix --}}
                                    <div class="price-section mb-2">
                                        <span class="price text-primary fw-bold">
                                            {{ $pack->products->sum(fn($product) => getProductWeightedSalePriceInPack($product)) }} FCFA
                                        </span>
                                    </div>
                                    
                                    <div class="info-bottom">
                                        {{-- Informations du vendeur --}}
                                        <div class="seller-info d-flex align-items-center mb-2">
                                            <img src="{{ getImage($pack->user->path_img) }}" class="rounded-circle" width="40" height="40" alt="">
                                            <span class="seller-name small m-2">{{ $pack->user->fullname }}</span>
                                        </div>
                                        {{-- Informations pratiques --}}
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="pack-stats">
                                                <small class="">
                                                    <i class="feather icon-package me-1"></i>
                                                    {{ $pack->products->count() }} produit(s)
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Boutons d'action --}}
                                    <div class="action-buttons mt-3">
                                        <div class="row">
                                            <div class="col-12">
                                                <a href="{{ route('mobile.packs.show', $pack->token) }}"  class="btn btn-outline-primary btn-sm w-100">
                                                    Détails
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12" id="emptyState">
                            <div class="empty-state text-center py-5">
                                <div class="empty-icon mb-3">
                                    <i class="feather icon-package" style="font-size: 4rem; color: #ddd;"></i>
                                </div>
                                <h5 class="">Aucun pack disponible</h5>
                                <p class="">Il n'y a actuellement aucun pack alimentaire disponible.</p>
                                <a href="{{ route('mobile.index') }}" class="btn btn-primary">
                                    <i class="feather icon-home me-2"></i>
                                    Retour à l'accueil
                                </a>
                            </div>
                        </div>
                        @endforelse
                    </div>

                    {{-- Message quand aucun résultat de recherche --}}
                    <div class="col-12" id="noResultsMessage" style="display: none;">
                        <div class="empty-state text-center py-5">
                            <div class="empty-icon mb-3">
                                <i class="feather icon-search" style="font-size: 4rem; color: #ddd;"></i>
                            </div>
                            <h5 class="">Aucun pack trouvé</h5>
                            <p class="">Aucun pack ne correspond à votre recherche.</p>
                            <button type="button" class="btn btn-primary" onclick="clearSearch()">
                                <i class="feather icon-refresh-cw me-2"></i>
                                Afficher tous les packs
                            </button>
                        </div>
                    </div>
                    
                    {{-- Pagination si nécessaire --}}
                    @if($packs->hasPages())
                        <div class="pagination-wrapper mt-4" id="paginationWrapper">
                            {{ $packs->appends(request()->input())->links('vendor.pagination.bootstrap-4') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Styles CSS additionnels --}}
    <style>
        .badge {
            font-size: 0.75rem;
        }

        .action-buttons .btn {
            transition: all 0.2s;
        }

        .action-buttons .btn:hover {
            transform: scale(1.02);
        }

        .seller-info {
            border-top: 1px solid #eee;
            padding-top: 8px;
        }

        /* Styles minimaux pour la recherche */
        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .btn-clear {
            position: absolute;
            right: 45px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            width: 20px;
            height: 20px;
        }

        .pack-item.hidden {
            display: none !important;
        }

        .highlight {
            background-color: #fff3cd;
            font-weight: bold;
        }
    </style>

    {{-- JavaScript pour la recherche --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const clearButton = document.getElementById('clearSearch');
            const searchResults = document.getElementById('searchResults');
            const resultCount = document.getElementById('resultCount');
            const packsContainer = document.getElementById('packsContainer');
            const noResultsMessage = document.getElementById('noResultsMessage');
            const paginationWrapper = document.getElementById('paginationWrapper');
            const emptyState = document.getElementById('emptyState');
            
            let searchTimeout;
            let allPacks = [];

            // Initialiser la liste des packs
            function initializePacks() {
                const packItems = document.querySelectorAll('.pack-item');
                allPacks = Array.from(packItems).map(item => ({
                    element: item,
                    name: item.dataset.packName,
                    originalHTML: item.innerHTML
                }));
            }

            // Fonction de recherche
            function performSearch(query) {
                const searchTerm = query.toLowerCase().trim();
                
                if (searchTerm === '') {
                    showAllPacks();
                    return;
                }

                let visibleCount = 0;
                
                allPacks.forEach(pack => {
                    const isMatch = pack.name.includes(searchTerm);
                    
                    if (isMatch) {
                        pack.element.classList.remove('hidden');
                        highlightText(pack.element, searchTerm);
                        visibleCount++;
                    } else {
                        pack.element.classList.add('hidden');
                    }
                });

                updateSearchResults(visibleCount, searchTerm);
                toggleNoResultsMessage(visibleCount === 0);
                togglePagination(false);
            }

            // Surligner le texte recherché
            function highlightText(element, searchTerm) {
                const titleLink = element.querySelector('.title a');
                if (titleLink) {
                    const originalText = titleLink.textContent;
                    const regex = new RegExp(`(${escapeRegExp(searchTerm)})`, 'gi');
                    const highlightedText = originalText.replace(regex, '<span class="highlight">$1</span>');
                    titleLink.innerHTML = highlightedText;
                }
            }

            // Échapper les caractères spéciaux pour regex
            function escapeRegExp(string) {
                return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            }

            // Afficher tous les packs
            function showAllPacks() {
                allPacks.forEach(pack => {
                    pack.element.classList.remove('hidden');
                    // Restaurer le contenu original
                    pack.element.innerHTML = pack.originalHTML;
                });
                
                updateSearchResults(allPacks.length, '');
                toggleNoResultsMessage(false);
                togglePagination(true);
            }

            // Mettre à jour les résultats de recherche
            function updateSearchResults(count, searchTerm) {
                resultCount.textContent = count;
                
                if (searchTerm !== '') {
                    searchResults.style.display = 'block';
                    clearButton.style.display = 'block';
                } else {
                    searchResults.style.display = 'none';
                    clearButton.style.display = 'none';
                }
            }

            // Afficher/masquer le message "aucun résultat"
            function toggleNoResultsMessage(show) {
                if (show) {
                    noResultsMessage.style.display = 'block';
                    if (emptyState) emptyState.style.display = 'none';
                } else {
                    noResultsMessage.style.display = 'none';
                    if (emptyState && allPacks.length === 0) {
                        emptyState.style.display = 'block';
                    }
                }
            }

            // Afficher/masquer la pagination
            function togglePagination(show) {
                if (paginationWrapper) {
                    paginationWrapper.style.display = show ? 'block' : 'none';
                }
            }

            // Fonction publique pour vider la recherche
            window.clearSearch = function() {
                searchInput.value = '';
                showAllPacks();
                searchInput.focus();
            };

            // Event listeners
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    performSearch(this.value);
                }, 300); // Délai pour éviter trop de recherches
            });

            searchInput.addEventListener('keyup', function(e) {
                if (e.key === 'Escape') {
                    clearSearch();
                }
            });

            clearButton.addEventListener('click', clearSearch);

            // Initialisation
            initializePacks();
        });
    </script>
@endsection