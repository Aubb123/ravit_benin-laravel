@extends('mobile/layouts/app')

@section('title')
    Devenir Ambassadeur
@endsection

@section('content')
    <div class="dz-flex-box">
        
        <!-- En-tête principal -->
        <div class="mb-4">
            <div class="alert alert-primary border-primary" style="border-left: 5px solid #007bff; background-color: #e7f3ff;">
                <div class="d-flex align-items-start">
                    <i class="fi fi-rr-star font-24 text-primary me-3 mt-1"></i>
                    <div>
                        <h5 class="alert-heading text-primary mb-3"><strong>🚀 Rejoignez notre communauté d'ambassadeurs</strong></h5>
                        <p class="mb-2" style="font-size: 14px; line-height: 1.6;">
                            Vous êtes un utilisateur satisfait de notre plateforme ? Vous souhaitez aller plus loin et participer à notre croissance tout en générant des revenus ?
                        </p>
                        <p class="mb-0" style="font-size: 14px; line-height: 1.6;">
                            <strong>Devenez ambassadeur !</strong> Choisissez la formule qui correspond le mieux à vos ambitions et rejoignez une communauté de partenaires engagés.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 1 : Devenir Partenaire -->
        <div class="mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="dz-icon style-2 icon-fill bg-primary me-3">
                            <i class="fi fi-rr-users font-24 text-white"></i>
                        </div>
                        <h5 class="mb-0 text-primary font-w600">🤝 Devenir ambassadeur</h5>
                    </div>
                    
                    <p class="mb-3" style="font-size: 14px; line-height: 1.6; color: #666;">
                        En tant que <strong>ambassadeur</strong>, vous bénéficiez d'un <strong>lien de parrainage personnel</strong> que vous pouvez partager avec vos amis, votre famille et vos connaissances.
                    </p>
                    
                    <div class="bg-light p-3 rounded mb-3">
                        <h6 class="font-w600 mb-2" style="font-size: 14px;">✨ Vos avantages :</h6>
                        <ul class="mb-0" style="font-size: 13px; line-height: 1.8; padding-left: 18px;">
                            <li>Lien de parrainage unique et personnalisé</li>
                            <li><strong>Gagnez des commissions</strong> sur chaque achat de vos filleuls</li>
                            <li>Tableau de bord pour suivre vos gains en temps réel</li>
                            <li>Retraits flexibles de vos commissions</li>
                            <li>Support dédié pour vous accompagner</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-success mb-3" style="font-size: 13px;">
                        <strong>💰 Exemple :</strong> Si un de vos filleuls commande pour 50 000 FCFA, vous gagnez automatiquement un pourcentage défini sur cette commande !
                    </div>
                    
                    <a href="{{ route('mobile.dashboard.affiliates') }}" class="btn btn-primary btn-lg btn-block" style="text-transform: none;">
                        <i class="fi fi-rr-rocket-launch me-2"></i>
                        DEVENIR AMBASSADEUR
                        <br>
                        <small style="font-size: 12px; opacity: 0.9;">Commencez à gagner dès maintenant</small>
                    </a>
                </div>
            </div>
        </div>

        <!-- Section 2 : Devenir Fournisseur -->
        <div class="mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="dz-icon style-2 icon-fill bg-success me-3">
                            <i class="fi fi-rr-box font-24 text-white"></i>
                        </div>
                        <h5 class="mb-0 text-success font-w600">📦 Devenir Fournisseur</h5>
                    </div>
                    
                    <p class="mb-3" style="font-size: 14px; line-height: 1.6; color: #666;">
                        Vous avez des produits de qualité à vendre ? Rejoignez notre réseau de <strong>fournisseurs</strong> et commercialisez vos articles sur notre plateforme avec une visibilité maximale.
                    </p>
                    
                    <div class="bg-light p-3 rounded mb-3">
                        <h6 class="font-w600 mb-2" style="font-size: 14px;">✨ Vos avantages :</h6>
                        <ul class="mb-0" style="font-size: 13px; line-height: 1.8; padding-left: 18px;">
                            <li>Vendez vos produits à des milliers de clients</li>
                            <li>Gestion simplifiée de vos stocks et commandes</li>
                            <li>Système de paiement sécurisé et rapide</li>
                            <li>Aucun frais d'inscription pour démarrer</li>
                            <li>Statistiques détaillées de vos ventes</li>
                            <li>Support marketing pour booster vos ventes</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-warning mb-3" style="font-size: 13px;">
                        <strong>🎯 Idéal pour :</strong> Commerçants, producteurs locaux, artisans, grossistes ou toute personne souhaitant vendre en ligne.
                    </div>
                    
                    <a href="{{ route('mobile.become.merchant.index') }}" class="btn btn-success btn-lg btn-block" style="text-transform: none;">
                        <i class="fi fi-rr-shopping-cart-add me-2"></i>
                        DEVENIR FOURNISSEUR
                        <br>
                        <small style="font-size: 12px; opacity: 0.9;">Commencez à vendre en ligne</small>
                    </a>
                </div>
            </div>
        </div>

        <!-- Section 3 : Devenir Investisseur -->
        <div class="mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="dz-icon style-2 icon-fill bg-warning me-3">
                            <i class="fi fi-rr-chart-line-up font-24 text-white"></i>
                        </div>
                        <h5 class="mb-0 text-warning font-w600">💎 Devenir Partenaire actif</h5>
                    </div>
                    
                    <p class="mb-3" style="font-size: 14px; line-height: 1.6; color: #666;">
                        Participez au développement de notre entreprise en devenant <strong>partenaire actif</strong>. Investissez dans notre structure et bénéficiez d'un <strong>retour sur capital attractif</strong>.
                    </p>
                    
                    <div class="bg-light p-3 rounded mb-3">
                        <h6 class="font-w600 mb-2" style="font-size: 14px;">✨ Vos avantages :</h6>
                        <ul class="mb-0" style="font-size: 13px; line-height: 1.8; padding-left: 18px;">
                            <li>Rendement attractif sur votre investissement</li>
                            <li>Contrat d'investissement sécurisé et transparent</li>
                            <li>Participez à la croissance d'une entreprise innovante</li>
                            <li>Rapports financiers réguliers</li>
                            <li>Plusieurs formules d'investissement disponibles</li>
                            <li>Possibilité de réinvestir vos bénéfices</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-info mb-3" style="font-size: 13px;">
                        <strong>📊 Investissement minimum :</strong> Des formules adaptées à tous les budgets, avec des retours proportionnels à votre investissement.
                    </div>
                    
                    <a href="{{ route('mobile.become.financiers.index') }}" class="btn btn-warning btn-lg btn-block text-white" style="text-transform: none;">
                        <i class="fi fi-rr-money-bill-wave me-2"></i>
                        DEVENIR PARTENAIRE ACTIF
                        <br>
                        <small style="font-size: 12px; opacity: 0.9;">Faites fructifier votre capital</small>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer d'encouragement -->
        <div class="mb-4">
            <div class="alert alert-light border text-center">
                <p class="mb-2" style="font-size: 14px;">
                    <strong>🎉 Rejoignez-nous dès aujourd'hui !</strong>
                </p>
                <p class="mb-0" style="font-size: 13px; color: #666;">
                    Des questions ? Contactez notre équipe support qui se fera un plaisir de vous accompagner dans votre choix.
                </p>
            </div>
        </div>

    </div>
@endsection