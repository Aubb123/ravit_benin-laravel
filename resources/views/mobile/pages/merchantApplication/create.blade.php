@extends('mobile/layouts/app')

@section('title')
    Devenir fournisseur
@endsection

@section('content')
    <div class="account-section">
        <!-- En-tête -->
        <div class="text-center mb-4">
            <div class="mb-3">
                <i class="fas fa-store fa-3x text-primary"></i>
            </div>
            <h3 class="fw-bold">Devenez fournisseur</h3>
            <p class="text-muted">Rejoignez notre plateforme et commencez à vendre vos produits dès aujourd'hui</p>
        </div>

        <!-- Avantages -->
        <div class="row mb-4">
            <div class="col-4 text-center">
                <div class="bg-light rounded-circle p-3 mx-auto mb-2" style="width: 60px; height: 60px;">
                    <i class="fas fa-chart-line text-success fa-lg"></i>
                </div>
                <small class="text-muted">Augmentez vos ventes</small>
            </div>
            <div class="col-4 text-center">
                <div class="bg-light rounded-circle p-3 mx-auto mb-2" style="width: 60px; height: 60px;">
                    <i class="fas fa-users text-info fa-lg"></i>
                </div>
                <small class="text-muted">Atteignez plus de clients</small>
            </div>
            <div class="col-4 text-center">
                <div class="bg-light rounded-circle p-3 mx-auto mb-2" style="width: 60px; height: 60px;">
                    <i class="fas fa-mobile-alt text-warning fa-lg"></i>
                </div>
                <small class="text-muted">Gestion simple</small>
            </div>
        </div>

        <form class="m-b20" method="POST" action="{{ route('mobile.become.merchant.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            
            <!-- Informations personnelles -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-user me-2"></i>Informations personnelles</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="first_name">Prénom <span class="text-danger">*</span></label>
                            <input type="text" id="first_name" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name') }}" placeholder="Votre prénom" maxlength="255"
                                   required>
                            @error('first_name') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="last_name">Nom <span class="text-danger">*</span></label>
                            <input type="text" id="last_name" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" placeholder="Votre nom de famille" maxlength="255"
                                   required>
                            @error('last_name') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="votre@email.com" maxlength="255" required>
                        @error('email') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="phone">Téléphone <span class="text-danger">*</span></label>
                        <input type="tel" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="+229 01234567" pattern="^\+2290\d{9}$" title="Format: +22901XXXXXXXX" required>
                        <div class="form-text">Format: +229 suivi de votre numéro</div>
                        @error('phone') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="address">Adresse complète <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('address') is-invalid @enderror" name="address" id="address" rows="3" placeholder="Votre adresse complète (quartier, ville, commune)" maxlength="500" required>{{ old('address') }}</textarea>
                        @error('address') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Informations sur l'entreprise/commerce -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-building me-2"></i>Informations sur votre commerce</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="business_name">Nom de votre commerce/entreprise <span class="text-danger">*</span></label>
                        <input type="text" id="business_name" class="form-control @error('business_name') is-invalid @enderror" name="business_name" value="{{ old('business_name') }}" placeholder="Ex: Boutique Chez Marie" maxlength="255"
                               required>
                        @error('business_name') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="business_description">Description de votre activité <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('business_description') is-invalid @enderror" name="business_description" id="business_description" rows="4" placeholder="Décrivez brièvement votre activité, vos produits ou services..." maxlength="1000"
                                  required>{{ old('business_description') }}</textarea>
                        @error('business_description') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="business_address">Adresse de votre commerce</label>
                        <textarea class="form-control @error('business_address') is-invalid @enderror" name="business_address" id="business_address" rows="5" placeholder="Si différente de votre adresse personnelle" maxlength="500">{{ old('business_address') }}</textarea>
                        @error('business_address') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="years_experience">Années d'expérience</label>
                        <select class="form-select @error('years_experience') is-invalid @enderror" name="years_experience" id="years_experience">
                            <option value="">Sélectionnez votre expérience</option>
                            <option value="0-1" {{ old('years_experience') == '0-1' ? 'selected' : '' }}>Moins d'1 an</option>
                            <option value="1-3" {{ old('years_experience') == '1-3' ? 'selected' : '' }}>1 à 3 ans</option>
                            <option value="3-5" {{ old('years_experience') == '3-5' ? 'selected' : '' }}>3 à 5 ans</option>
                            <option value="5-10" {{ old('years_experience') == '5-10' ? 'selected' : '' }}>5 à 10 ans</option>
                            <option value="10+" {{ old('years_experience') == '10+' ? 'selected' : '' }}>Plus de 10 ans</option>
                        </select>
                        @error('years_experience') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Informations sur les produits -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-box me-2"></i>Vos produits principaux</h6>
                </div>
                <div class="card-body">
                    <div id="products-container">
                        <!-- Produit 1 (obligatoire) -->
                        <div class="product-item border rounded p-3 mb-3" data-index="0">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Produit 1 <span class="text-danger">*</span></h6>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="product_name_0">Nom du produit <span class="text-danger">*</span></label>
                                    <input type="text" id="product_name_0" class="form-control @error('products.0.name') is-invalid @enderror" name="products[0][name]" value="{{ old('products.0.name') }}" placeholder="Ex: Riz local" maxlength="255" required>
                                    @error('products.0.name') <div class="invalid-feedback">{{ $message }}</div>  @enderror
                                </div>
   
                                {{--<div class="col-md-6 mb-3">
                                    <label class="form-label" for="product_price_0">Prix unitaire (FCFA) <span class="text-danger">*</span></label>
                                    <input type="number" id="product_price_0" class="form-control @error('products.0.price') is-invalid @enderror" name="products[0][price]" value="{{ old('products.0.price') }}" placeholder="1000" min="0" max="999999999" step="1" required>
                                    @error('products.0.price')      <div class="invalid-feedback">{{ $message }}</div>  @enderror
                                </div>--}}
                            </div>
                            
                            {{--<div class="mb-3">
                                <label class="form-label" for="product_image_0">Photos du produit</label>
                                <input type="file" class="form-control @error('products.0.image') is-invalid @enderror" id="product_image_0" name="products[0][image]" accept=".png, .jpg">
                                <div class="form-text">Formats acceptés: JPG, PNG. Taille max: 2MB par image.</div>
                                @error('products.0.image')  <div class="invalid-feedback">{{ $message }}</div> @enderror
                                @error('products.0.image.*')  <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>--}}

                            <div class="mb-3">
                                <label class="form-label" for="product_description_0">Description du produit</label>
                                <textarea class="form-control @error('products.0.description') is-invalid @enderror" id="product_description_0" name="products[0][description]" rows="5" placeholder="Décrivez votre produit..." maxlength="500">{{ old('products.0.description') }}</textarea>
                                @error('products.0.description')  <div class="invalid-feedback">{{ $message }}</div>  @enderror
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-outline-info" id="add-product">
                        <i class="fas fa-plus me-2"></i>Ajouter un autre produit
                    </button>
                    
                    <div class="form-text mt-2">Maximum 5 produits autorisés</div>
                    @error('products') 
                        <div class="text-danger mt-2">{{ $message }}</div> 
                    @enderror
                </div>
            </div>

            <!-- Conditions et soumission -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" id="terms" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                        <label class="form-check-label" for="terms">
                            J'accepte les <a href="{{ route('mobile.terms.and.conditions') }}" class="text-primary" target="_blank">conditions d'utilisation</a> et la <a href="{{ route('mobile.privacy.policy') }}" class="text-primary" target="_blank">politique de confidentialité</a> <span class="text-danger">*</span>
                        </label>
                        @error('terms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100" id="submit-btn">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status"></span>
                        <i class="fas fa-paper-plane me-2"></i>Soumettre ma demande
                    </button>
                </div>
            </div>

        </form>
        
        <!-- Contact support -->
        <div class="text-center">
            <p class="text-muted">
                <i class="fas fa-question-circle me-1"></i>
                Besoin d'aide ? <a href="{{ route('mobile.contacts.index') }}" class="text-primary">Contactez notre support</a>
            </p>
        </div>
    </div>
    
    <style>
        .product-item {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff !important;
            transition: all 0.3s ease;
        }
        
        .product-item:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .card-header {
            font-weight: 600;
        }
        
        .form-label {
            font-weight: 500;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }
        
        .text-danger {
            font-weight: 600;
        }
        
        .form-control:focus,
        .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .invalid-feedback {
            display: block;
        }
        
        .alert {
            border: none;
            border-radius: 10px;
        }
        
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }
    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let productIndex = 1;
            const addProductBtn = document.getElementById('add-product');
            const productsContainer = document.getElementById('products-container');
            const form = document.querySelector('form');
            const submitBtn = document.getElementById('submit-btn');
            
            // Fonction pour ajouter un produit
            addProductBtn.addEventListener('click', function() {
                if (productIndex < 5) { // Limite à 5 produits maximum
                    const productHTML = `
                        <div class="product-item border rounded p-3 mb-3" data-index="${productIndex}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Produit ${productIndex + 1}</h6>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-product" title="Supprimer ce produit">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="product_name_${productIndex}">Nom du produit</label>
                                    <input type="text" id="product_name_${productIndex}" class="form-control" name="products[${productIndex}][name]" placeholder="Ex: Igname" maxlength="255">
                                </div>
                            
                                {{--<div class="col-md-6 mb-3">
                                    <label class="form-label" for="product_price_${productIndex}">Prix unitaire (FCFA)</label>
                                    <input type="number" id="product_price_${productIndex}" class="form-control" name="products[${productIndex}][price]" placeholder="1000" min="0" max="999999999" step="1">
                                </div>--}}
                            </div>

                            {{--<div class="mb-3">
                                <label class="form-label" for="product_image_${productIndex}">Photos du produit</label>
                                <input type="file" class="form-control" id="product_image_${productIndex}" name="products[${productIndex}][image][]" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" multiple>
                                <div class="form-text">Formats acceptés: JPG, PNG, GIF, WebP. Taille max: 2MB par image.</div>
                            </div>--}}
                            
                            <div class="mb-3">
                                <label class="form-label" for="product_description_${productIndex}">Description du produit</label>
                                <textarea class="form-control" id="product_description_${productIndex}"
                                          name="products[${productIndex}][description]" rows="5" placeholder="Décrivez votre produit..."
                                          maxlength="500"></textarea>
                            </div>
                        </div>
                    `;
                    
                    productsContainer.insertAdjacentHTML('beforeend', productHTML);
                    productIndex++;
                    
                    if (productIndex >= 5) {
                        addProductBtn.style.display = 'none';
                    }
                    
                    // Réattacher les événements aux nouveaux boutons de suppression
                    attachRemoveEvents();
                }
            });
            
            // Fonction pour attacher les événements de suppression
            function attachRemoveEvents() {
                const removeButtons = document.querySelectorAll('.remove-product');
                removeButtons.forEach(button => {
                    button.removeEventListener('click', removeProduct); // Éviter les doublons
                    button.addEventListener('click', removeProduct);
                });
            }
            
            // Fonction pour supprimer un produit
            function removeProduct(e) {
                if (confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')) {
                    e.target.closest('.product-item').remove();
                    addProductBtn.style.display = 'block';
                    
                    // Réindexer les produits restants
                    const remainingProducts = document.querySelectorAll('.product-item');
                    remainingProducts.forEach((product, index) => {
                        const title = product.querySelector('h6');
                        if (title) {
                            title.textContent = `Produit ${index + 1}${index === 0 ? ' *' : ''}`;
                        }
                    });
                }
            }
            
            // Attacher les événements initiaux
            attachRemoveEvents();
            
            // Auto-dismiss alerts après 5 secondes
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.querySelector('.btn-close')) {
                        alert.querySelector('.btn-close').click();
                    }
                }, 5000);
            });
        });
    </script>
@endsection