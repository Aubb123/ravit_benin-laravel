@section('title')
    Onboarding
@endsection

@include('mobile/layouts/partials/start')

    <div class="page-wrapper">
        <!-- splash -->        
        <div class="loader-screen" id="splashscreen" style="background-image: url('{{ asset(getEnvFolder() . 'mobile/assets/images/background/bg1_vs2.jpg') }}'); background-color: red;">
            <img src="{{ asset(getEnvFolder() . 'mobile/assets/images/preloader/circle1.png') }}" class="circle-1" alt="">
            <img src="{{ asset(getEnvFolder() . 'mobile/assets/images/preloader/circle2.png') }}" class="circle-2" alt="">
            <div class="main-screen">
                <div class="loader">
                    <!-- <img src="{{ asset(getEnvFolder() . 'mobile/assets/images/preloader/logo.png') }}" class="wow zoomInDown" alt=""> -->
                </div>
                <div class="load-text">
                    <span>R</span>
                    <span>a</span>
                    <span>v</span>
                    <span>i</span>
                    <span>T</span>
                </div>
            </div>
            <p class="version wow bounceIn" data-wow-duration="0.5s" data-wow-delay="1s">Tous droits réservés - © {{ date('Y') }}</p>                                        
        </div>
        <!-- splash-->

        <!-- Welcome Start -->
        <main class="page-content">
            <div class="container p-0">
                <div class="welcome-area">
                    <div class="bg-shape">
                        <img class="vector-1" src="{{ asset(getEnvFolder() . 'mobile/assets/images/welcome/vector1.svg') }}" alt="">
                        <img class="vector-2" src="{{ asset(getEnvFolder() . 'mobile/assets/images/welcome/vector2.svg') }}" alt="">
                    </div>
                    <div class="welcome-inner fixed-wrapper">
                        <div class="swiper get-started">
                            <div class="swiper-wrapper">
                                <!-- Slide 1: Présentation du service -->
                                <div class="swiper-slide">
                                    <div class="slide-info">
                                        <div class="dz-media">
                                            <img src="{{ asset(getEnvFolder() . 'mobile/others/assets/img/01.png') }}" alt="">
                                        </div>
                                        <div class="slide-content">
                                            <h3 class="dz-title" data-swiper-parallax="-300">Découvrez nos packs alimentaires</h3>
                                            <p data-swiper-parallax="-100">Commandez vos repas équilibrés et savoureux directement depuis votre mobile. Une solution pratique pour tous vos besoins alimentaires.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Slide 2: Système de crédit -->
                                <div class="swiper-slide">
                                    <div class="slide-info">
                                        <div class="dz-media">
                                            <svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                                                <!-- Carte de crédit -->
                                                <rect x="40" y="80" width="120" height="75" rx="8" fill="#ff0000" stroke="#cc0000" stroke-width="2"/>
                                                <rect x="40" y="95" width="120" height="12" fill="#cc0000"/>
                                                
                                                <!-- Puce -->
                                                <rect x="55" y="110" width="15" height="12" rx="2" fill="#ff0000"/>
                                                <rect x="57" y="112" width="11" height="8" rx="1" fill="#cc0000"/>
                                                
                                                <!-- Numéros de carte -->
                                                <rect x="80" y="115" width="8" height="2" fill="white" rx="1"/>
                                                <rect x="90" y="115" width="8" height="2" fill="white" rx="1"/>
                                                <rect x="100" y="115" width="8" height="2" fill="white" rx="1"/>
                                                <rect x="110" y="115" width="8" height="2" fill="white" rx="1"/>
                                                
                                                <rect x="80" y="125" width="8" height="2" fill="white" rx="1"/>
                                                <rect x="90" y="125" width="8" height="2" fill="white" rx="1"/>
                                                <rect x="100" y="125" width="8" height="2" fill="white" rx="1"/>
                                                <rect x="110" y="125" width="8" height="2" fill="white" rx="1"/>
                                                
                                                <!-- Bouclier sécurité -->
                                                <path d="M100,40 L100,20 L85,25 L85,40 Q85,55 100,60 Q115,55 115,40 L115,25 Z" fill="#ff0000"/>
                                                <path d="M95,35 L98,40 L105,30" stroke="white" stroke-width="3" fill="none" stroke-linecap="round"/>
                                                
                                                <!-- Cadenas -->
                                                <rect x="130" y="125" width="12" height="8" fill="#6c757d" rx="1"/>
                                                <path d="M133,125 Q136,120 139,125" stroke="#6c757d" stroke-width="2" fill="none"/>
                                                
                                                <!-- Symboles monétaires -->
                                                <text x="50" y="175" font-family="Arial" font-size="14" fill="#ff0000" font-weight="bold">€</text>
                                                <text x="70" y="175" font-family="Arial" font-size="14" fill="#ff0000" font-weight="bold">$</text>
                                                <text x="90" y="175" font-family="Arial" font-size="14" fill="#ff0000" font-weight="bold">₦</text>
                                                <text x="130" y="175" font-family="Arial" font-size="12" fill="#6c757d">CRÉDIT</text>
                                            </svg>
                                        </div>
                                        <div class="slide-content">
                                            <h3 class="dz-title" data-swiper-parallax="-300">Payez à crédit en toute sécurité</h3>
                                            <p data-swiper-parallax="-100">Profitez de nos packs alimentaires même sans argent immédiat. Votre crédit actif garantit vos commandes pour plus de flexibilité.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Slide 3: Programme d'affiliation -->
                                <div class="swiper-slide">
                                    <div class="slide-info">
                                        <div class="dz-media">
                                            <img src="{{ asset(getEnvFolder() . 'mobile/others/assets/img/02.png') }}" alt="">
                                        </div>
                                        <div class="slide-content">
                                            <h3 class="dz-title" data-swiper-parallax="-300">Gagnez avec notre programme d'affiliation</h3>
                                            <p data-swiper-parallax="-100">Parrainez vos proches et obtenez des récompenses en nature. Constituez votre équipe d'affiliés et suivez vos performances.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Slide 4: Suivi et gestion -->
                                <div class="swiper-slide">
                                    <div class="slide-info">
                                        <div class="dz-media">
                                            <svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                                                <!-- Écran du tableau de bord -->
                                                <rect x="30" y="40" width="140" height="100" rx="8" fill="#f8f9fa" stroke="#6c757d" stroke-width="2"/>
                                                
                                                <!-- Barre de navigation -->
                                                <rect x="30" y="40" width="140" height="15" rx="8" fill="#ff0000"/>
                                                <circle cx="40" cy="47" r="2" fill="white"/>
                                                <circle cx="48" cy="47" r="2" fill="white"/>
                                                <circle cx="56" cy="47" r="2" fill="white"/>
                                                
                                                <!-- Graphiques -->
                                                <!-- Graphique en barres -->
                                                <rect x="45" y="70" width="4" height="20" fill="#ff0000"/>
                                                <rect x="52" y="65" width="4" height="25" fill="#ff0000"/>
                                                <rect x="59" y="75" width="4" height="15" fill="#ff0000"/>
                                                <rect x="66" y="60" width="4" height="30" fill="#ff0000"/>
                                                
                                                <!-- Graphique circulaire -->
                                                <circle cx="120" cy="80" r="15" fill="none" stroke="#e9ecef" stroke-width="4"/>
                                                <circle cx="120" cy="80" r="15" fill="none" stroke="#ff0000" stroke-width="4" 
                                                       stroke-dasharray="35 65" transform="rotate(-90 120 80)"/>
                                                <text x="120" y="85" text-anchor="middle" font-family="Arial" font-size="8" fill="#ff0000" font-weight="bold">65%</text>
                                                
                                                <!-- Métriques -->
                                                <rect x="40" y="105" width="25" height="15" rx="2" fill="#e9ecef"/>
                                                <text x="52" y="115" text-anchor="middle" font-family="Arial" font-size="6" fill="#495057">COMMANDES</text>
                                                
                                                <rect x="75" y="105" width="25" height="15" rx="2" fill="#e9ecef"/>
                                                <text x="87" y="115" text-anchor="middle" font-family="Arial" font-size="6" fill="#495057">CRÉDIT</text>
                                                
                                                <rect x="110" y="105" width="25" height="15" rx="2" fill="#e9ecef"/>
                                                <text x="122" y="115" text-anchor="middle" font-family="Arial" font-size="6" fill="#495057">GAINS</text>
                                                
                                                <!-- Mobile/responsive -->
                                                <rect x="75" y="160" width="50" height="30" rx="5" fill="#6c757d"/>
                                                <rect x="78" y="163" width="44" height="20" rx="2" fill="#f8f9fa"/>
                                                
                                                <!-- Notifications -->
                                                <circle cx="160" cy="50" r="5" fill="#ff0000"/>
                                                <text x="160" y="54" text-anchor="middle" font-family="Arial" font-size="6" fill="white" font-weight="bold">3</text>
                                                
                                                <!-- Icônes de fonctionnalités -->
                                                <rect x="45" y="125" width="8" height="8" rx="1" fill="#ff0000"/>
                                                <rect x="58" y="125" width="8" height="8" rx="1" fill="#cc0000"/>
                                                <rect x="71" y="125" width="8" height="8" rx="1" fill="#ff0000"/>
                                                <rect x="84" y="125" width="8" height="8" rx="1" fill="#cc0000"/>
                                            </svg>
                                        </div>
                                        <div class="slide-content">
                                            <h3 class="dz-title" data-swiper-parallax="-300">Suivez vos commandes et performances</h3>
                                            <p data-swiper-parallax="-100">Gérez vos commandes, votre crédit actif et vos gains d'affiliation depuis un tableau de bord intuitif et complet.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-btn">
                                <div class="swiper-pagination style-1 flex-1"></div>
                            </div>
                        </div>
                    </div>
                    <div class="bottom-btn">
                        <a href="{{ route('mobile.index') }}" class="btn btn-thin rounded-xl text-uppercase btn-lg w-100 btn-primary">Commencer</a>
                    </div>
                </div>
            </div>
        </main>
        <!-- Welcome End -->
        
    </div>
@include('mobile/layouts/partials/end')


