@extends('mobile/layouts/app')

@section('title')
Conditions d'utilisation
@endsection

@section('content')
<div class="dz-authentication-area">

    <div class="main-logo">
        <a href="{{ route('mobile.index') }}" class="back-btn">
            <i class="feather icon-arrow-left"></i>
        </a>
        @include('auth/includes/logo')
    </div>

    <div class="container">
        <!-- Start Page-content -->
        <div class="title-bar">
            <h5 class="title">Conditions Générales d'Utilisation (CGU)</h5>
            <a href="{{ route('mobile.index') }}">RaviT</a>
        </div>
        
        <div class="cgu-content mb-4">
            <p class="text-muted small">
                <strong>Application RaviT</strong><br>
                Dernière mise à jour : {{-- date('d/m/Y') --}} 01/01/2026
            </p>

            <!-- Section 1 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">1. Présentation de RaviT</h6>
                <p>
                    RaviT est une application mobile de <strong>ravitaillement alimentaire</strong>, permettant aux utilisateurs 
                    de commander des <strong>produits alimentaires et d'hygiène</strong> et de bénéficier d'un 
                    <strong>paiement différé</strong> selon des conditions définies.
                </p>
                <p class="small">
                    L'application RaviT est un produit de <strong>AXE Compagnie</strong>, immatriculée au RCCM sous le numéro 
                    <strong>RBCOT/17 A 31838</strong>, IFU <strong>0201710010456</strong>.
                </p>
                <p class="small">
                    <i class="feather icon-map-pin me-1"></i> Ilot 1404 – Maison AHOUI, Quartier Houéyiho, Cotonou<br>
                    <i class="feather icon-phone me-1"></i> 01 96 50 06 69
                </p>
            </div>

            <!-- Section 2 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">2. Objet des CGU</h6>
                <p>
                    Les présentes Conditions Générales d'Utilisation ont pour objet de définir les règles d'accès 
                    et d'utilisation de l'application RaviT, les droits et obligations des utilisateurs, les conditions 
                    de commande, de livraison et de paiement.
                </p>
                <div class="alert alert-warning" role="alert">
                    <i class="feather icon-alert-circle me-2"></i>
                    Toute utilisation de l'application implique l'<strong>acceptation pleine et entière</strong> des présentes CGU.
                </div>
            </div>

            <!-- Section 3 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">3. Accès à l'application</h6>
                <p>L'application RaviT est accessible :</p>
                <ul class="ps-3">
                    <li>via application mobile (Android)</li>
                    <li>aux personnes physiques majeures ou mineures sous responsabilité légale</li>
                </ul>
                <p>Certaines fonctionnalités nécessitent :</p>
                <ul class="ps-3">
                    <li>la création d'un compte utilisateur</li>
                    <li>la validation du numéro de téléphone</li>
                    <li>des informations exactes et à jour</li>
                </ul>
            </div>

            <!-- Section 4 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">4. Création de compte utilisateur</h6>
                <p>Pour créer un compte, l'utilisateur doit fournir :</p>
                <ul class="ps-3">
                    <li>un nom et prénom</li>
                    <li>un numéro de téléphone valide</li>
                    <li>une zone de résidence desservie</li>
                    <li>toute information jugée nécessaire au bon fonctionnement du service</li>
                </ul>
                <p class="text-muted small">
                    L'utilisateur s'engage à fournir des informations <strong>exactes, sincères et vérifiables</strong>. 
                    Tout compte est personnel et l'utilisateur est responsable de toute activité réalisée via son compte.
                </p>
            </div>

            <!-- Section 5 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">5. Fonctionnement du service RaviT</h6>
                <div class="alert alert-info" role="alert">
                    <i class="feather icon-info me-2"></i>
                    RaviT ne livre <strong>pas des repas</strong>, mais des <strong>produits alimentaires et d'hygiène</strong> 
                    sous forme de packs ou de commandes personnalisées.
                </div>
                <p>Le service repose sur :</p>
                <ul class="ps-3">
                    <li>la livraison de produits à domicile ou en point de retrait</li>
                    <li>un paiement différé (crédit) accordé selon le profil utilisateur</li>
                    <li>un système de score de crédit interne</li>
                </ul>
            </div>

            <!-- Section 6 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">6. Commande et livraison</h6>
                <p><strong>6.1 Commande</strong></p>
                <p>L'utilisateur sélectionne un pack ou des produits disponibles, valide sa commande et choisit le mode de livraison.</p>
                
                <p class="mt-3"><strong>6.2 Livraison</strong></p>
                <p>La livraison est assurée dans les zones suivantes :</p>
                <ul class="ps-3">
                    <li><i class="feather icon-map-pin me-1 text-success"></i> Cotonou</li>
                    <li><i class="feather icon-map-pin me-1 text-success"></i> Abomey-Calavi et environs</li>
                </ul>
                <p class="text-muted small">
                    Les délais sont indiqués lors de la commande. L'utilisateur doit fournir une 
                    <strong>adresse claire, accessible et exacte</strong>. Tout retard dû à une adresse erronée 
                    ou à l'absence de l'utilisateur engage sa responsabilité.
                </p>
            </div>

            <!-- Section 7 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">7. Paiement, crédit et caution</h6>
                <p><strong>7.1 Principe du crédit</strong></p>
                <p>
                    RaviT permet à l'utilisateur de recevoir ses produits <strong>avant paiement intégral</strong>, 
                    avec un délai pouvant aller jusqu'à <strong>30 jours</strong>, selon son profil.
                </p>
                
                <p class="mt-3"><strong>7.2 Absence de caution séparée</strong></p>
                <div class="alert alert-success" role="alert">
                    <i class="feather icon-check-circle me-2"></i>
                    L'utilisateur <strong>n'a pas besoin de déposer une caution distincte</strong> avant de commander. 
                    Le montant de la première commande est automatiquement crédité sur le compte utilisateur et fait office de caution.
                </div>
                
                <p class="mt-3"><strong>7.3 Compte utilisateur</strong></p>
                <p>
                    Le coût de la commande est versé sur le <strong>compte RaviT</strong> de l'utilisateur et utilisé 
                    comme garantie jusqu'au règlement complet.
                </p>
            </div>

            <!-- Section 8 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">8. Délais, échéances et défaut de paiement</h6>
                <p>
                    Un <strong>compte à rebours automatique</strong> du délai de paiement est visible dans le tableau de bord, 
                    rubrique <strong>"Mes commandes"</strong>.
                </p>
                <ul class="ps-3">
                    <li><i class="feather icon-check text-success me-1"></i> En cas de paiement dans les délais : score de crédit amélioré</li>
                    <li><i class="feather icon-alert-triangle text-warning me-1"></i> En cas de retard : la caution peut être utilisée pour remboursement</li>
                    <li><i class="feather icon-x-circle text-danger me-1"></i> En cas de retards répétés : réduction ou suspension du crédit</li>
                </ul>
            </div>

            <!-- Section 9 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">9. Score de crédit</h6>
                <p>
                    RaviT attribue un <strong>score de crédit interne</strong> basé notamment sur :
                </p>
                <ul class="ps-3">
                    <li>le respect des délais de paiement</li>
                    <li>la régularité des commandes</li>
                    <li>le comportement global sur la plateforme</li>
                </ul>
                <p>Un bon score permet :</p>
                <ul class="ps-3">
                    <li><i class="feather icon-trending-up text-success me-1"></i> d'augmenter le plafond de crédit</li>
                    <li><i class="feather icon-gift text-primary me-1"></i> d'accéder à des avantages supplémentaires</li>
                </ul>
            </div>

            <!-- Section 10 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">10. Annulation de commande</h6>
                <p>Une commande peut être annulée :</p>
                <ul class="ps-3">
                    <li>avant préparation ou expédition</li>
                    <li>en cas d'indisponibilité majeure</li>
                    <li>en cas de force majeure</li>
                </ul>
                <p class="text-muted small">
                    Une commande déjà livrée ne peut être annulée sauf cas exceptionnel validé par RaviT.
                </p>
            </div>

            <!-- Section 11 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">11. Responsabilités</h6>
                <p><strong>11.1 Responsabilité de RaviT</strong></p>
                <p>RaviT s'engage à fournir des produits conformes, respecter les délais annoncés dans la mesure du possible et assurer un service sécurisé.</p>
                
                <p class="mt-3"><strong>11.2 Responsabilité de l'utilisateur</strong></p>
                <p>L'utilisateur est responsable des informations fournies, de la disponibilité lors de la livraison et du respect des échéances de paiement.</p>
            </div>

            <!-- Section 12 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">12. Données personnelles</h6>
                <p>
                    RaviT collecte certaines données uniquement pour le bon fonctionnement du service et l'amélioration 
                    de l'expérience utilisateur.
                </p>
                <div class="alert alert-info" role="alert">
                    <i class="feather icon-shield me-2"></i>
                    <strong>Aucune géolocalisation précise n'est effectuée.</strong> Les données ne sont ni vendues ni cédées 
                    à des tiers non autorisés.
                </div>
            </div>

            <!-- Section 13 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">13. Programme de parrainage et récompenses</h6>
                <p>Le parrainage :</p>
                <ul class="ps-3">
                    <li>est limité à un seul niveau</li>
                    <li>est calculé sur les <strong>bénéfices</strong>, jamais sur le chiffre d'affaires</li>
                    <li>peut donner lieu à des récompenses en nature, points ou espèces</li>
                </ul>
                <p class="text-muted small">Les modalités peuvent évoluer à tout moment.</p>
            </div>

            <!-- Section 14 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">14. Suspension et résiliation</h6>
                <p>RaviT se réserve le droit de :</p>
                <ul class="ps-3">
                    <li>suspendre un compte en cas d'abus</li>
                    <li>résilier définitivement un compte en cas de fraude ou non-respect grave des CGU</li>
                </ul>
            </div>

            <!-- Section 15 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">15. Modification des CGU</h6>
                <p>
                    RaviT peut modifier les présentes CGU à tout moment. Les utilisateurs seront informés via 
                    l'application ou le site.
                </p>
            </div>

            <!-- Section 16 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">16. Droit applicable et juridiction compétente</h6>
                <p>
                    Les présentes CGU sont régies par le <strong>droit béninois</strong>. 
                    Tout litige relève de la compétence du <strong>Tribunal de commerce</strong>.
                </p>
            </div>

            <!-- Section 17 - Contact -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">17. Contact</h6>
                <p>Pour toute question :</p>
                <ul class="list-unstyled">
                    <li><i class="feather icon-phone me-2 text-success"></i> (229) 01 96 50 06 69 / 01 41 18 68 08</li>
                    <li><i class="feather icon-globe me-2 text-primary"></i> mobile.ravit.bj</li>
                    <li><i class="feather icon-globe me-2 text-primary"></i> ravitbenin.com</li>
                </ul>
            </div>

            <!-- Acceptation -->
            <div class="alert alert-primary text-center mt-4" role="alert">
                <i class="feather icon-check-circle me-2"></i>
                En utilisant RaviT, vous acceptez l'ensemble de ces conditions d'utilisation.
            </div>
        </div>
        <!-- End Page-content -->
    </div>

</div>

@endsection

@push('styles')
<style>
    .cgu-content {
        font-size: 14px;
        line-height: 1.6;
    }
    .cgu-section {
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    .cgu-section h6 {
        margin-bottom: 12px;
        font-size: 16px;
    }
    .cgu-section p {
        margin-bottom: 10px;
    }
    .cgu-section ul {
        margin-bottom: 10px;
    }
    .cgu-section ul li {
        margin-bottom: 5px;
    }
</style>
@endpush