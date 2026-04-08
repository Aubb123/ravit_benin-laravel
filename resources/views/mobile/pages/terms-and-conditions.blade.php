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
                Date d'entrée en vigueur : 01/01/2026
            </p>

            <!-- Section 1 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">1. Acceptation des Conditions</h6>
                <p>
                    En utilisant l'application RaviT, vous acceptez expressément les présentes conditions d'utilisation.
                </p>
                <div class="alert alert-warning" role="alert">
                    <i class="feather icon-alert-circle me-2"></i>
                    Si vous n'acceptez pas ces conditions, vous <strong>ne devez pas utiliser</strong> l'application.
                </div>
            </div>

            <!-- Section 2 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">2. Description du Service</h6>
                <p>
                    RaviT fournit des <strong>packs alimentaires et d'hygiène</strong> adaptés à différents profils 
                    (étudiants, jeunes professionnels, familles, méga-familles) et facilite leur commande, paiement et livraison.
                </p>
                <p class="text-muted small">
                    L'application peut également offrir des fonctionnalités complémentaires liées à la 
                    gestion des commandes et au suivi des livraisons.
                </p>
            </div>

            <!-- Section 3 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">3. Disponibilité des Produits</h6>
                <ul class="ps-3">
                    <li>Les produits inclus dans les packs sont sélectionnés selon les stocks et les partenariats établis par RaviT.</li>
                </ul>
                <div class="alert alert-info mt-2" role="alert">
                    <i class="feather icon-package me-2"></i>
                    <strong>Clause sur les marques :</strong> Les marques de produits présentées peuvent être remplacées 
                    par des marques <strong>équivalentes</strong> si elles ne sont pas disponibles au moment de la préparation 
                    de votre commande. RaviT s'engage à maintenir un niveau de <strong>qualité et de composition équivalent</strong> 
                    lors de tout remplacement.
                </div>
            </div>

            <!-- Section 4 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">4. Création et Gestion du Compte</h6>
                <p>L'utilisation de RaviT peut nécessiter la création d'un compte personnel.</p>
                <ul class="ps-3">
                    <li>Vous êtes responsable de la <strong>confidentialité</strong> de vos informations de connexion.</li>
                    <li>Vous êtes responsable de toutes les activités réalisées via votre compte.</li>
                    <li>RaviT se réserve le droit de <strong>suspendre ou supprimer</strong> votre compte en cas de violation des présentes conditions.</li>
                </ul>
            </div>

            <!-- Section 5 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">5. Commandes et Paiement</h6>
                <ul class="ps-3">
                    <li>Les commandes sont soumises à la disponibilité des produits et à la confirmation de paiement.</li>
                    <li>Les informations de paiement fournies doivent être <strong>exactes et à jour</strong>.</li>
                    <li>Les frais applicables sont clairement indiqués avant la finalisation de la commande.</li>
                </ul>
            </div>

            <!-- Section 6 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">6. Livraison</h6>
                <p>
                    RaviT met tout en œuvre pour assurer la livraison dans les délais indiqués, mais ne peut 
                    <strong>garantir un délai exact</strong> en cas de contraintes logistiques.
                </p>
                <p class="text-muted small">
                    Tout retard ou incident de livraison sera traité conformément aux procédures internes 
                    et aux lois en vigueur.
                </p>
            </div>

            <!-- Section 7 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">7. Responsabilités</h6>
                <ul class="ps-3">
                    <li>
                        RaviT fournit les services <strong>"tels quels"</strong> et n'est pas responsable des 
                        dommages indirects ou imprévus liés à l'utilisation de l'application.
                    </li>
                    <li>
                        RaviT garantit que les produits proposés respectent les 
                        <strong>normes sanitaires et de qualité</strong> locales.
                    </li>
                </ul>
            </div>

            <!-- Section 8 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">8. Modification des Conditions</h6>
                <p>
                    RaviT peut modifier les présentes conditions à tout moment. Les mises à jour seront 
                    publiées sur l'application et votre <strong>utilisation continue</strong> constitue 
                    votre acceptation des nouvelles conditions.
                </p>
            </div>

            <!-- Section 9 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">9. Propriété Intellectuelle</h6>
                <p>
                    Tous les contenus de l'application, y compris les textes, images, logos et marques, 
                    sont la <strong>propriété exclusive de RaviT</strong> ou de ses partenaires.
                </p>
                <div class="alert alert-warning" role="alert">
                    <i class="feather icon-lock me-2"></i>
                    Toute utilisation non autorisée est <strong>strictement interdite</strong>.
                </div>
            </div>

            <!-- Section 10 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">10. Protection des Données</h6>
                <div class="alert alert-info" role="alert">
                    <i class="feather icon-shield me-2"></i>
                    RaviT collecte et utilise vos données personnelles conformément à sa 
                    <strong>Politique de Confidentialité</strong>, disponible dans l'application.
                </div>
            </div>

            <!-- Section 11 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">11. Résiliation</h6>
                <p>
                    RaviT se réserve le droit de <strong>suspendre ou de résilier</strong> votre accès 
                    en cas de non-respect des présentes conditions.
                </p>
            </div>

            <!-- Section 12 -->
            <div class="cgu-section mb-4">
                <h6 class="fw-bold text-primary">12. Loi Applicable et Juridiction</h6>
                <p>
                    Les présentes conditions sont régies par les <strong>lois de la République du Bénin</strong>. 
                    Tout litige sera soumis aux <strong>tribunaux compétents du Bénin</strong>.
                </p>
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