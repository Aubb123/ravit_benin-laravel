<!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
        <head>
            <title>{{config('app.name')}} - @yield('title')</title>
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, minimal-ui, viewport-fit=cover">
            <link rel="shortcut icon" type="image/x-icon" href="{{ asset(getEnvFolder() . 'mobile/assets/images/app-logo/favicon.png')}}">
            
            <!-- PWA Version -->
            <link rel="manifest" href="{{ asset(getEnvFolder() . 'mobile/assets/manifest.json') }}">
            
            <!-- Global CSS -->
            <link href="{{ asset(getEnvFolder() . 'mobile/assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css')}}" rel="stylesheet">
            <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'mobile/assets/vendor/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.css')}}">
	        <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'mobile/assets/vendor/nouislider/nouislider.min.css') }}">
            <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'mobile/assets/vendor/swiper/swiper-bundle.min.css')}}">
            
            <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'mobile/assets/css/style.css')}}">
            <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'mobile/assets/vendor/wow/css/libs/animate.css') }}">

            
            <!-- Google Fonts -->
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800;900&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet">

            <!-- Others  -->
            <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'mobile/others/assets/css/others.css')}}">
            <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'mobile/sweetalert2/dist/sweetalert2.min.css')}}">
            <script src="{{ asset(getEnvFolder() . 'mobile/sweetalert2/dist/sweetalert2.all.min.js')}}"> </script>

            <style>
                 /* CSS du Préloader */
                /* CSS du Préloader */
                /* CSS du Préloader */
                /* CSS du Préloader */
                /* CSS du Préloader */
                .preloader-overlay {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(255, 255, 255, 0.9);
                    z-index: 9999;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    backdrop-filter: blur(5px);
                }

                .preloader-content {
                    text-align: center;
                    color: #333;
                }

                .spinner {
                    width: 70px;
                    text-align: center;
                    margin: 0 auto 20px;
                }

                .spinner > div {
                    width: 18px;
                    height: 18px;
                    background-color: #ff0000;
                    border-radius: 100%;  
                    display: inline-block;
                    animation: sk-bouncedelay 1.4s infinite ease-in-out both;
                }

                .spinner .bounce1 {
                    animation-delay: -0.32s;
                }

                .spinner .bounce2 {
                    animation-delay: -0.16s;
                }

                @keyframes sk-bouncedelay {
                    0%, 80%, 100% { 
                        transform: scale(0);
                    } 40% { 
                        transform: scale(1.0);
                    }
                }

                .preloader-text {
                    font-size: 16px;
                    margin: 0;
                    font-weight: 500;
                }

                /* Cache le contenu principal pendant le chargement initial */
                .page-loading .dz-nav-floting {
                    opacity: 0;
                }
            </style>

            @yield('style')

        </head>   
        <body>
            <div class="page-wrapper">

                <!-- Préloader Global -->
                <div id="global-preloader" class="preloader-overlay" style="display: none;">
                    <div class="preloader-content">
                        <div class="spinner">
                            <div class="bounce1"></div>
                            <div class="bounce2"></div>
                            <div class="bounce3"></div>
                        </div>
                        <p class="preloader-text">Chargement...</p>
                    </div>
                </div>