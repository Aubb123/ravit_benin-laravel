@extends('mobile/layouts/app')

@section('title')
    Modifier le pack - {{ $pack->name }}
@endsection

@section('content')
    <div class="#">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Personnaliser votre pack
                </h5>
            </div>
            
            <div class="card-body">
                <!-- Informations du pack -->
                <div class="pack-info mb-4">
                    <h6 class="text-primary">{{ $pack->name }}</h6>
                    <div class="alert">
                        <h6>Prix du pack original : <span class="text-primary" id="pack-price">{{ $pack->products->sum(fn($product) => getProductWeightedSalePriceInPack($product)) }}</span> FCFA </h6>
                        <br>
                        <h6>Prix actuel : <span class="text-primary" id="current-total">0</span> FCFA </h6>
                        <br>
                        <h6 id="price-comparison" class="text-success">Économie : <span id="savings-amount">0</span> FCFA</h6>
                    </div>
                </div>

                <form id="pack-form" action="{{ route('mobile.packs.custom', $pack->token) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div id="products-wrapper">
                        @foreach($pack->products as $index => $prd)
                            <div class="row product-group mb-3 p-3 border rounded" data-product-id="{{ $prd->id }}">
                                
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-floating form-floating-outline">
                                            <select class="form-control product-select" name="product_token[]" required {{ $prd->id == 1 ? 'disabled' : '' }}>
                                                <option value="">-- Sélectionner un produit --</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->token }}" data-price="{{ $product->sale_price }}" data-product-id="{{ $product->id }}" {{ $product->token == $prd->token ? 'selected' : '' }}>
                                                        {{ $product->name }} - {{ $product->sale_price }} FCFA
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label>Produit{{ $prd->id == 1 ? ' (obligatoire)' : '' }}</label>
                                            
                                            @if($prd->id == 1)
                                                <!-- Champ caché pour soumettre la valeur quand le select est disabled -->
                                                <input type="hidden" name="product_token[]" value="{{ $prd->token }}">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-6 mt-2">
                                        <div class="form-floating form-floating-outline">
                                            <input class="form-control qty-input" name="qty[]" type="number" min="1" value="{{ $prd->pivot->qty }}" required>
                                            <label>Qté</label>
                                        </div>
                                    </div>
                           
                                    <div class="col-6 mt-2">
                                        @if($prd->id != 1)
                                            <button type="button" class="btn btn-danger btn-sm remove-btn m-1">
                                                Retirer
                                            </button>
                                        @else
                                            <span class="badge bg-info m-1 p-2">
                                                <i class="fas fa-lock me-1"></i>
                                                Obligatoire
                                            </span>
                                        @endif
                                    </div>

                                </div>

                                <!-- Prix du produit (caché) -->
                                <input type="hidden" class="product-price" value="{{ $prd->sale_price }}">
                                
                                <!-- Affichage du sous-total -->
                                <div class="col-12 mt-2">
                                    <small class="text-muted">
                                        Sous-total : <span class="subtotal">{{ $prd->sale_price * $prd->pivot->qty }}</span> FCFA
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-center mb-4">
                        <button type="button" id="add-product" class="btn btn-outline-primary">
                            <i class="fas fa-plus me-2"></i>
                            Ajouter un produit
                        </button>
                    </div>

                    <!-- Résumé -->
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title">Résumé de votre commande</h6>
                            <div class="d-flex justify-content-between">
                                <span>Total des produits :</span>
                                <strong><span id="final-total">0</span> FCFA</strong>
                            </div>
                            <div class="d-flex justify-content-between" id="price-difference">
                                <span id="difference-label">Économie :</span>
                                <span id="difference-amount">0 FCFA</span>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="row mt-4">
                        <div class="col-6">
                            <a href="{{ route('mobile.packs.show', $pack->token) }}" class="btn btn-secondary w-100">
                                <i class="fas fa-arrow-left me-2"></i>
                                Retour
                            </a>
                        </div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary w-100" id="submit-btn">
                                Commander
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const packPrice = parseFloat(document.getElementById('pack-price').textContent);
            const addButton = document.getElementById('add-product');
            const submitButton = document.getElementById('submit-btn');
            
            // Mettre à jour les totaux au chargement
            updateTotals();

            // Ajouter un nouveau produit
            addButton.addEventListener('click', function() {
                const wrapper = document.getElementById('products-wrapper');
                let firstGroup = wrapper.querySelector('.product-group:not([data-product-id="1"])');
                
                // Si aucun groupe modifiable n'existe, créer le template depuis zéro
                if (!firstGroup) {
                    const newGroup = createProductGroupTemplate();
                    wrapper.appendChild(newGroup);
                } else {
                    // Cloner un groupe modifiable existant
                    const newGroup = firstGroup.cloneNode(true);

                    // Retirer l'attribut data-product-id pour les nouveaux groupes
                    newGroup.removeAttribute('data-product-id');

                    // Réinitialiser les valeurs
                    newGroup.querySelectorAll('select, input').forEach(input => {
                        if (input.type === 'number') {
                            input.value = '1';
                        } else if (input.tagName === 'SELECT') {
                            input.value = '';
                            input.disabled = false; // S'assurer que le select n'est pas disabled
                        } else if (input.type === 'hidden' && input.name === 'product_token[]') {
                            // Retirer les champs cachés des clones (uniquement pour produit ID 1)
                            input.remove();
                        }
                    });

                    // Afficher le bouton de suppression
                    const removeBtn = newGroup.querySelector('.remove-btn');
                    if (removeBtn) {
                        removeBtn.style.display = 'inline-block';
                    }
                    
                    // Retirer le badge "Obligatoire" s'il existe
                    const badge = newGroup.querySelector('.badge');
                    if (badge) {
                        badge.remove();
                    }
                    
                    // Réinitialiser le label
                    const label = newGroup.querySelector('label');
                    if (label) {
                        label.textContent = 'Produit';
                    }
                    
                    // Réinitialiser le prix caché
                    newGroup.querySelector('.product-price').value = '0';
                    newGroup.querySelector('.subtotal').textContent = '0';

                    wrapper.appendChild(newGroup);
                }
                updateTotals();
            });

            // Fonction pour créer un template de groupe de produits
            function createProductGroupTemplate() {
                const template = document.createElement('div');
                template.className = 'row product-group mb-3 p-3 border rounded';
                
                template.innerHTML = `
                    <div class="row">
                        <div class="col-12">
                            <div class="form-floating form-floating-outline">
                                <select class="form-control product-select" name="product_token[]" required>
                                    <option value="">-- Sélectionner un produit --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->token }}" data-price="{{ $product->sale_price }}" data-product-id="{{ $product->id }}">
                                            {{ $product->name }} - {{ $product->sale_price }} FCFA
                                        </option>
                                    @endforeach
                                </select>
                                <label>Produit</label>
                            </div>
                        </div>
                        <div class="col-6 mt-2">
                            <div class="form-floating form-floating-outline">
                                <input class="form-control qty-input" name="qty[]" type="number" min="1" value="1" required>
                                <label>Qté</label>
                            </div>
                        </div>
                        <div class="col-6 mt-2">
                            <button type="button" class="btn btn-danger btn-sm remove-btn m-1">
                                Retirer
                            </button>
                        </div>
                    </div>
                    
                    <!-- Prix du produit (caché) -->
                    <input type="hidden" class="product-price" value="0">
                    
                    <!-- Affichage du sous-total -->
                    <div class="col-12 mt-2">
                        <small class="text-muted">
                            Sous-total : <span class="subtotal">0</span> FCFA
                        </small>
                    </div>
                `;
                
                return template;
            }

            // Supprimer un produit (mais pas le produit ID 1)
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-btn') || e.target.closest('.remove-btn')) {
                    const productGroup = e.target.closest('.product-group');
                    const productId = productGroup.getAttribute('data-product-id');
                    
                    // Empêcher la suppression du produit ID 1
                    if (productId === '1') {
                        Swal.fire({
                            title: '<span style="color: rgb(255, 142, 22);">Non autorisé</span>',
                            html: '<span style="color: rgb(0, 0, 0);">Ce produit est obligatoire et ne peut pas être retiré du pack.</span>',
                            icon: 'warning',
                            confirmButtonText: 'OK',
                            confirmButtonColor: 'rgb(255, 142, 22)',
                        });
                        return;
                    }
                    
                    productGroup.remove();
                    updateTotals();
                }
            });

            // Écouter les changements de produit
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('product-select')) {
                    const productGroup = e.target.closest('.product-group');
                    const selectedOption = e.target.options[e.target.selectedIndex];
                    const price = selectedOption.dataset.price || 0;
                    const productId = selectedOption.dataset.productId;
                    
                    // Mettre à jour le data-product-id du groupe
                    if (productId) {
                        productGroup.setAttribute('data-product-id', productId);
                    }
                    
                    productGroup.querySelector('.product-price').value = price;
                    updateTotals();
                }
            });

            // Écouter les changements de quantité
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('qty-input')) {
                    updateTotals();
                }
            });

            function updateTotals() {
                let total = 0;
                const productGroups = document.querySelectorAll('.product-group');
                
                productGroups.forEach(group => {
                    const select = group.querySelector('.product-select');
                    const qtyInput = group.querySelector('.qty-input');
                    const subtotalSpan = group.querySelector('.subtotal');
                    
                    if (select.value && qtyInput.value) {
                        const selectedOption = select.options[select.selectedIndex];
                        const price = parseFloat(selectedOption.dataset.price || 0);
                        const qty = parseInt(qtyInput.value) || 0;
                        const subtotal = price * qty;
                        
                        subtotalSpan.textContent = subtotal.toFixed(0);
                        total += subtotal;
                    } else {
                        subtotalSpan.textContent = '0';
                    }
                });

                // Mettre à jour l'affichage du total
                document.getElementById('current-total').textContent = total.toFixed(0);
                document.getElementById('final-total').textContent = total.toFixed(0);
                
                // Calculer et afficher la différence avec le prix original
                const difference = total - packPrice;
                const priceComparison = document.getElementById('price-comparison');
                const savingsAmount = document.getElementById('savings-amount');
                const differenceLabel = document.getElementById('difference-label');
                const differenceAmount = document.getElementById('difference-amount');
                
                if (difference > 0) {
                    // Coût supplémentaire
                    priceComparison.className = 'text-warning';
                    savingsAmount.textContent = difference.toFixed(0);
                    priceComparison.innerHTML = 'Coût supplémentaire : <span id="savings-amount">' + difference.toFixed(0) + '</span> FCFA';
                    
                    differenceLabel.textContent = 'Coût supplémentaire :';
                    differenceAmount.textContent = difference.toFixed(0) + ' FCFA';
                    differenceAmount.className = 'text-warning';
                } else if (difference < 0) {
                    // Économie
                    priceComparison.className = 'text-success';
                    savingsAmount.textContent = Math.abs(difference).toFixed(0);
                    priceComparison.innerHTML = 'Économie : <span id="savings-amount">' + Math.abs(difference).toFixed(0) + '</span> FCFA';
                    
                    differenceLabel.textContent = 'Économie :';
                    differenceAmount.textContent = Math.abs(difference).toFixed(0) + ' FCFA';
                    differenceAmount.className = 'text-success';
                } else {
                    // Prix identique
                    priceComparison.className = 'text-info';
                    savingsAmount.textContent = '0';
                    priceComparison.innerHTML = 'Prix identique au pack original';
                    
                    differenceLabel.textContent = 'Différence :';
                    differenceAmount.textContent = '0 FCFA';
                    differenceAmount.className = 'text-info';
                }

                // Le bouton d'ajout est toujours activé maintenant
                addButton.disabled = false;
                addButton.innerHTML = '<i class="fas fa-plus me-2"></i>Ajouter un produit';
                addButton.classList.remove('btn-outline-secondary');
                addButton.classList.add('btn-outline-primary');

                // Contrôler le bouton de soumission (seulement si aucun produit)
                if (total === 0) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-ban me-2"></i>Sélectionner des produits';
                } else {
                    submitButton.disabled = false;
                    if (difference > 0) {
                        submitButton.innerHTML = 'Commander (+' + difference.toFixed(0) + ' FCFA)';
                    } else {
                        submitButton.innerHTML = 'Commander';
                    }
                }

                // Réactiver toutes les options de produits
                productGroups.forEach(group => {
                    const select = group.querySelector('.product-select');
                    const options = select.querySelectorAll('option');
                    
                    options.forEach(option => {
                        if (option.value) {
                            option.disabled = false;
                            option.textContent = option.textContent.replace(' (Trop cher)', '');
                        }
                    });
                });
            }

            // Gestion du click sur le bouton Commander
            document.getElementById('submit-btn').addEventListener('click', function(e) {
                e.preventDefault();
                
                const total = parseFloat(document.getElementById('final-total').textContent);
                
                if (total === 0) {
                    Swal.fire({
                        title: '<span style="color: rgb(255, 142, 22);">' + 'Attention !' + '</span>',
                        html: '<span style="color: rgb(0, 0, 0);">' + "Veuillez sélectionner au moins un produit" + '</span>',
                        icon: 'warning',
                        confirmButtonText: 'OK',
                        confirmButtonColor: 'rgb(255, 142, 22)',
                    });
                    return false;
                }

                // Confirmation si le prix dépasse l'original
                const difference = total - packPrice;
                if (difference > 0) {
                    Swal.fire({
                        title: '<span style="color: rgb(54, 162, 235);">' + 'Confirmation' + '</span>',
                        html: '<span style="color: rgb(0, 0, 0);">' + 
                              "Votre commande dépasse le prix du pack original de <strong>" + difference.toFixed(0) + " FCFA</strong>.<br>" +
                              "Voulez-vous continuer ?" + '</span>',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Oui, continuer',
                        cancelButtonText: 'Annuler',
                        confirmButtonColor: 'rgb(54, 162, 235)',
                        cancelButtonColor: 'rgb(255, 99, 132)',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Soumettre le formulaire directement
                            document.getElementById('pack-form').submit();
                        }
                    });
                } else {
                    // Pas de dépassement, soumettre directement
                    document.getElementById('pack-form').submit();
                }
            });
        });
    </script>
@endsection