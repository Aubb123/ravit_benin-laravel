        </div>
          
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/js/jquery.js')}}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/vendor/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.js') }}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/vendor/nouislider/nouislider.min.js') }}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/vendor/wnumb/wNumb.js') }}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/js/noui-slider.init.js') }}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/js/dz.carousel.js')}}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/vendor/wow/dist/wow.min.js') }}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/js/settings.js')}}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/js/custom.js')}}"></script>
        <script src="{{ asset(getEnvFolder() . 'mobile/assets/index.js')}}"></script>

        <script>
            new WOW().init();
            
            var wow = new WOW(
            {
            boxClass:     'wow',       // animated element css class (default is wow)
            animateClass: 'animated',  // animation css class (default is animated)
            offset:       50,          // distance to the element when triggering the animation (default is 0)
            mobile:       false        // trigger animations on mobile devices (true is default)
            });
            wow.init();
        </script>
        
        <!-- JavaScript du Préloader -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const preloader = document.getElementById('global-preloader');
                const body = document.body;
                
                // Fonction pour afficher le préloader
                function showPreloader(text = 'Chargement...') {
                    const preloaderText = preloader.querySelector('.preloader-text');
                    if (preloaderText) {
                        preloaderText.textContent = text;
                    }
                    preloader.style.display = 'flex';
                }
                
                // Fonction pour masquer le préloader
                function hidePreloader() {
                    preloader.style.display = 'none';
                    body.classList.remove('page-loading');
                }

                // Gestion du chargement initial de la page
                if (document.readyState === 'loading') {
                    body.classList.add('page-loading');
                    showPreloader('Chargement de la page...');
                }

                // Masquer le préloader une fois la page chargée
                window.addEventListener('load', function() {
                    setTimeout(hidePreloader, 500); // Petit délai pour une transition plus fluide
                });

                // Gestion des formulaires
                const forms = document.querySelectorAll('form');
                forms.forEach(form => {
                    form.addEventListener('submit', function(e) {
                        // Vérifie si le formulaire est valide avant d'afficher le préloader
                        if (form.checkValidity()) {
                            const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                            const actionText = submitBtn ? submitBtn.textContent.trim() : 'Traitement...';
                            showPreloader(`${actionText} : En cours...`);
                        }
                    });
                });

                // Gestion des liens avec navigation
                const links = document.querySelectorAll('a[href]:not([href^="#"]):not([href^="javascript:"]):not([href^="mailto:"]):not([href^="tel:"]):not([target="_blank"])');
                links.forEach(link => {
                    // Évite les liens qui ouvrent des modals ou des actions JavaScript
                    if (!link.hasAttribute('data-bs-toggle') && 
                        !link.hasAttribute('data-toggle') && 
                        !link.classList.contains('no-preloader')) {
                        
                        link.addEventListener('click', function(e) {
                            // Vérifie si c'est un clic normal (pas Ctrl+clic, etc.)
                            if (!e.ctrlKey && !e.metaKey && !e.shiftKey && e.button === 0) {
                                showPreloader('Chargement en cours...');
                            }
                        });
                    }
                });

                // Gestion des boutons avec attribut data-preloader
                const preloaderButtons = document.querySelectorAll('[data-preloader]');
                preloaderButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const preloaderText = button.getAttribute('data-preloader') || 'Chargement...';
                        showPreloader(preloaderText);
                    });
                });

                // Masquer le préloader si l'utilisateur revient en arrière
                window.addEventListener('pageshow', function(e) {
                    if (e.persisted) {
                        hidePreloader();
                    }
                });

                // Masquer le préloader en cas d'erreur de navigation
                window.addEventListener('beforeunload', function() {
                    // Le préloader sera masqué automatiquement lors du déchargement
                });
            });
        </script>

        @yield('scripts')

    </body>
</html>