@extends('mobile/layouts/app')

@section('title')
    Politique de confidentialité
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

        <div class="title-bar">
            <h5 class="title">Politique de Confidentialité</h5>
            <a href="{{ route('mobile.index') }}">RaviT</a>
        </div>

        <div class="policy-content mb-4">

            <p class="text-muted small">
                <strong>Application RaviT</strong><br>
                Dernière mise à jour : 01/01/2026
            </p>

            <p class="mb-4">
                Chez RaviT, votre confiance est notre priorité. Nous nous engageons à protéger vos 
                données personnelles et à les utiliser uniquement pour fournir nos services.
            </p>

            <!-- Section 1 -->
            <div class="policy-section mb-4">
                <h6 class="fw-bold text-primary">1. Données collectées</h6>
                <p>Nous collectons uniquement les informations nécessaires au fonctionnement de l'application :</p>

                <!-- Tableau Data Safety -->
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-sm data-safety-table">
                        <thead class="table-primary">
                            <tr>
                                <th>Type de données</th>
                                <th>Utilisation</th>
                                <th class="text-center">Partage avec des tiers</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="feather icon-user me-1 text-primary"></i> Nom / Prénom</td>
                                <td>Création de compte et suivi de commande</td>
                                <td class="text-center"><span class="badge bg-success">Non</span></td>
                            </tr>
                            <tr>
                                <td><i class="feather icon-phone me-1 text-primary"></i> Numéro de téléphone</td>
                                <td>Identification et support client (WhatsApp / téléphone)</td>
                                <td class="text-center"><span class="badge bg-success">Non</span></td>
                            </tr>
                            <tr>
                                <td><i class="feather icon-map-pin me-1 text-primary"></i> Adresse de livraison</td>
                                <td>Livraison des packs</td>
                                <td class="text-center"><span class="badge bg-success">Non</span></td>
                            </tr>
                            <tr>
                                <td><i class="feather icon-shopping-bag me-1 text-primary"></i> Historique des commandes</td>
                                <td>Suivi des commandes, gestion du crédit</td>
                                <td class="text-center"><span class="badge bg-success">Non</span></td>
                            </tr>
                            <tr>
                                <td><i class="feather icon-smartphone me-1 text-primary"></i> Informations sur l'appareil</td>
                                <td>Statistiques d'usage et débogage</td>
                                <td class="text-center"><span class="badge bg-success">Non</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Section 2 -->
            <div class="policy-section mb-4">
                <h6 class="fw-bold text-primary">2. Utilisation des données</h6>
                <p>Vos données sont utilisées pour :</p>
                <ul class="ps-3">
                    <li><i class="feather icon-user-check me-1 text-success"></i> Créer et gérer votre compte utilisateur</li>
                    <li><i class="feather icon-package me-1 text-success"></i> Traiter vos commandes et livraisons</li>
                    <li><i class="feather icon-headphones me-1 text-success"></i> Offrir un support client efficace</li>
                    <li><i class="feather icon-trending-up me-1 text-success"></i> Suivre l'activité pour améliorer nos services</li>
                </ul>
            </div>

            <!-- Section 3 -->
            <div class="policy-section mb-4">
                <h6 class="fw-bold text-primary">3. Partage des données</h6>
                <div class="alert alert-success" role="alert">
                    <i class="feather icon-shield me-2"></i>
                    Nous ne partageons <strong>aucune donnée personnelle</strong> avec des tiers à des fins 
                    publicitaires ou commerciales.
                </div>
                <ul class="ps-3">
                    <li>Les données sont utilisées uniquement pour les services internes de RaviT.</li>
                    <li>Traitement des commandes, support client, suivi de l'activité.</li>
                </ul>
            </div>

            <!-- Section 4 -->
            <div class="policy-section mb-4">
                <h6 class="fw-bold text-primary">4. Sécurité des données</h6>
                <ul class="ps-3">
                    <li>
                        <i class="feather icon-lock me-1 text-warning"></i>
                        Toutes les données sont <strong>chiffrées en transit et au repos</strong>.
                    </li>
                    <li>
                        <i class="feather icon-users me-1 text-warning"></i>
                        L'accès est strictement limité au <strong>personnel autorisé</strong> de RaviT.
                    </li>
                </ul>

                <!-- Résumé Data Safety -->
                <div class="data-safety-summary mt-3 p-3 rounded">
                    <p class="fw-bold mb-2">
                        <i class="feather icon-info me-1 text-primary"></i> 
                        Résumé Data Safety (Google Play)
                    </p>
                    <ul class="list-unstyled mb-0">
                        <li>
                            <i class="feather icon-check-circle me-1 text-success"></i>
                            Collecte de données : <strong>Oui</strong>
                        </li>
                        <li>
                            <i class="feather icon-x-circle me-1 text-danger"></i>
                            Partage avec d'autres parties : <strong>Non</strong>
                        </li>
                        <li>
                            <i class="feather icon-check-circle me-1 text-success"></i>
                            Données chiffrées : <strong>Oui</strong>
                        </li>
                        <li>
                            <i class="feather icon-check-circle me-1 text-success"></i>
                            Possibilité de suppression : <strong>Oui</strong>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Section 5 -->
            <div class="policy-section mb-4">
                <h6 class="fw-bold text-primary">5. Données sensibles / Enfants</h6>
                <ul class="ps-3">
                    <li>
                        <i class="feather icon-x-circle me-1 text-danger"></i>
                        Aucune collecte de données sensibles (santé, race, orientation, etc.)
                    </li>
                    <li>
                        <i class="feather icon-alert-triangle me-1 text-warning"></i>
                        Les enfants utilisant l'application doivent être supervisés par un parent ou tuteur.
                    </li>
                </ul>
            </div>

            <!-- Section 6 -->
            <div class="policy-section mb-4">
                <h6 class="fw-bold text-primary">6. Suppression et contrôle des données</h6>
                <p>Vous pouvez demander à tout moment :</p>
                <ul class="ps-3">
                    <li><i class="feather icon-trash-2 me-1 text-danger"></i> La <strong>suppression</strong> de vos données</li>
                    <li><i class="feather icon-download me-1 text-primary"></i> L'<strong>export</strong> de vos informations personnelles</li>
                </ul>
                <p class="text-muted small">
                    Pour toute demande, contactez-nous via l'application ou à 
                    <strong>support@ravit.bj</strong>.
                </p>
            </div>

            <!-- Section 7 -->
            <div class="policy-section mb-4">
                <h6 class="fw-bold text-primary">7. Modifications de la politique</h6>
                <p>
                    Nous pouvons mettre à jour cette politique pour refléter les changements dans notre 
                    application ou la législation applicable. Les mises à jour seront communiquées 
                    <strong>via l'application</strong>.
                </p>
            </div>

            <!-- Contact -->
            <div class="policy-section mb-4">
                <h6 class="fw-bold text-primary">
                    <i class="feather icon-mail me-1"></i> Contact
                </h6>
                <ul class="list-unstyled">
                    <li>
                        <i class="feather icon-mail me-2 text-primary"></i>
                        <a href="mailto:support@ravit.bj">support@ravit.bj</a>
                    </li>
                    <li>
                        <i class="feather icon-phone me-2 text-success"></i>
                        (229) 01 96 50 06 69 / 01 41 18 68 08
                    </li>
                    <li>
                        <i class="feather icon-globe me-2 text-primary"></i>
                        mobile.ravit.bj
                    </li>
                </ul>
            </div>

            <!-- Acceptation -->
            <div class="alert alert-primary text-center mt-4" role="alert">
                <i class="feather icon-check-circle me-2"></i>
                En utilisant RaviT, vous acceptez notre politique de confidentialité.
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .policy-content {
        font-size: 14px;
        line-height: 1.6;
    }
    .policy-section {
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    .policy-section h6 {
        margin-bottom: 12px;
        font-size: 16px;
    }
    .policy-section p {
        margin-bottom: 10px;
    }
    .policy-section ul {
        margin-bottom: 10px;
    }
    .policy-section ul li {
        margin-bottom: 5px;
    }
    .data-safety-table thead th {
        font-size: 13px;
        vertical-align: middle;
    }
    .data-safety-table tbody td {
        font-size: 13px;
        vertical-align: middle;
    }
    .data-safety-summary {
        background: #e8f4fd;
        border-left: 4px solid #0d6efd;
        font-size: 13px;
    }
    .data-safety-summary ul li {
        margin-bottom: 4px;
    }
</style>
@endpush