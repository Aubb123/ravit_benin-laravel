<!-- Sidebar -->
    <div class="sidebar dz-floting-sidebar">
        <div class="sidebar-header">
            <div class="app-logo">
                <img class="logo-dark" src="{{ asset(getEnvFolder() . 'mobile/assets/images/app-logo/logo.png')}}" alt="logo">
                <img class="logo-white d-none" src="{{ asset(getEnvFolder() . 'mobile/assets/images/app-logo/logo-white.png')}}" alt="logo">
            </div>
            <div class="title-bar mb-0">
                <h4 class="title font-w600">{{config('app.name')}} Menus</h4>
                <a href="javascript:void(0);" class="floating-close"><i class="feather icon-x"></i></a>
            </div>
        </div>
        <ul class="nav navbar-nav">	
            <li>
                <a class="nav-link @if(request()->routeIs('mobile.index')) active @endif" href="{{ route('mobile.index') }}">
                    <span class="dz-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 8.40002V21C3 21.2652 3.10536 21.5196 3.29289 21.7071C3.48043 21.8947 3.73478 22 4 22H20C20.2652 22 20.5196 21.8947 20.7071 21.7071C20.8946 21.5196 21 21.2652 21 21V8.40002C21.0001 8.23638 20.96 8.07523 20.8833 7.93069C20.8066 7.78616 20.6956 7.66265 20.56 7.57102L12.56 2.17102C12.3946 2.05924 12.1996 1.99951 12 1.99951C11.8004 1.99951 11.6054 2.05924 11.44 2.17102L3.44 7.57102C3.30443 7.66265 3.19342 7.78616 3.11671 7.93069C3.03999 8.07523 2.99992 8.23638 3 8.40002V8.40002ZM14 20H10V14H14V20ZM5 8.93202L12 4.20702L19 8.93202V20H16V13C16 12.7348 15.8946 12.4804 15.7071 12.2929C15.5196 12.1054 15.2652 12 15 12H9C8.73478 12 8.48043 12.1054 8.29289 12.2929C8.10536 12.4804 8 12.7348 8 13V20H5V8.93202Z" fill="#BDBDBD"/>
                        </svg>
                    </span>
                    <span>Accueil</span>
                </a>
            </li>
            <li>
                <a class="nav-link" href="{{ route('mobile.dashboard.index') }}">
                    <span class="dz-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21.733 21.68C21.8274 21.5791 21.8999 21.4598 21.9458 21.3295C21.9918 21.1992 22.0102 21.0608 22 20.923L21 7.923C20.9806 7.67135 20.8667 7.43636 20.6813 7.26517C20.4958 7.09397 20.2524 6.99925 20 7H17C17 5.67392 16.4733 4.40215 15.5356 3.46447C14.5979 2.52678 13.3261 2 12 2C10.674 2 9.40219 2.52678 8.46451 3.46447C7.52682 4.40215 7.00004 5.67392 7.00004 7H4.00004C3.74764 6.99925 3.50429 7.09397 3.31882 7.26517C3.13335 7.43636 3.01947 7.67135 3.00004 7.923L2.00004 20.923C1.98941 21.0607 2.0074 21.199 2.05287 21.3294C2.09834 21.4597 2.17031 21.5793 2.26425 21.6804C2.35819 21.7816 2.47206 21.8622 2.5987 21.9172C2.72533 21.9722 2.86198 22.0004 3.00004 22H21C21.1377 22 21.2738 21.9715 21.3999 21.9165C21.5261 21.8614 21.6395 21.7809 21.733 21.68V21.68ZM12 4C12.7957 4 13.5588 4.31607 14.1214 4.87868C14.684 5.44129 15 6.20435 15 7H9.00004C9.00004 6.20435 9.31611 5.44129 9.87872 4.87868C10.4413 4.31607 11.2044 4 12 4V4ZM4.08004 20L4.92604 9H7.00004V11C7.00004 11.2652 7.1054 11.5196 7.29293 11.7071C7.48047 11.8946 7.73482 12 8.00004 12C8.26526 12 8.51961 11.8946 8.70715 11.7071C8.89468 11.5196 9.00004 11.2652 9.00004 11V9H15V11C15 11.2652 15.1054 11.5196 15.2929 11.7071C15.4805 11.8946 15.7348 12 16 12C16.2653 12 16.5196 11.8946 16.7071 11.7071C16.8947 11.5196 17 11.2652 17 11V9H19.074L19.92 20H4.08004Z" fill="#BDBDBD"/>
                        </svg>
                    </span>
                    <span>Tableau de bord</span>
                </a>
            </li>
            <li>
                <a class="nav-link @if(request()->routeIs('mobile.packs.index')) active @endif" href="{{ route('mobile.packs.index') }}">
                    <span class="dz-icon">
                        <i class="fi fi-rr-box-open-full"></i>
                    </span>
                    <span>Nos packs</span>
                </a>
            </li>
            <li>
                <a class="nav-link" href="{{ route('mobile.dashboard.orders.index') }}">
                    <span class="dz-icon">
                        <i class="fi fi-rr-box-open-full"></i>
                    </span>
                    <span>Mes commandes</span>
                </a>
            </li>
            <li>
                <a class="nav-link @if(request()->routeIs('mobile.blogs.index') || request()->routeIs('mobile.blogs.show')) active @endif" href="{{ route('mobile.blogs.index') }}">
                    <span class="dz-icon">
                        <i class="fi fi-rr-apps-add"></i>
                    </span>
                    <span>Actualités</span>
                </a>
            </li>
            <li>
                <a class="nav-link @if(request()->routeIs('mobile.faqs.index')) active @endif" href="{{ route('mobile.faqs.index') }}">
                    <span class="dz-icon">
                        <i class="fi fi-rr-box-open-full"></i>
                    </span>
                    <span>Faqs</span>
                </a>
            </li>
            <li>
                <a class="nav-link @if(request()->routeIs('mobile.contacts.index')) active @endif" href="{{ route('mobile.contacts.index') }}">
                    <span class="dz-icon">
                        <i class="fi fi-rr-box-open-full"></i>
                    </span>
                    <span>Contacts</span>
                </a>
            </li>
            {{--<li>
                <a class="nav-link @if(request()->routeIs('mobile.rewards.index')) active @endif" href="{{ route('mobile.rewards.index') }}">
                    <span class="dz-icon">
                        <i class="fi fi-rr-box-open-full"></i>
                    </span>
                    <span>Promos</span>
                </a>
            </li>--}}
            <li>
                <a class="nav-link @if(request()->routeIs('mobile.become.merchant.index')) active @endif" href="{{ route('mobile.become.merchant.index') }}">
                    <span class="dz-icon">
                        <i class="fi fi-rr-box-open-full"></i>
                    </span>
                    <span>Devenir fournisseur</span>
                </a>
            </li>
            
            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <li>
                    <a class="nav-link @if(request()->routeIs('mobile.users.show')) active @endif" href="{{ route('mobile.users.show') }}">
                        <span class="dz-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_329_300)">
                                    <path d="M15.7 11.7171C16.6839 10.9477 17.4031 9.89048 17.7575 8.69283C18.1118 7.49518 18.0836 6.21681 17.6767 5.03597C17.2698 3.85513 16.5046 2.8307 15.4877 2.10553C14.4708 1.38036 13.253 0.990601 12.004 0.990601C10.755 0.990601 9.53719 1.38036 8.52031 2.10553C7.50342 2.8307 6.73819 3.85513 6.33131 5.03597C5.92443 6.21681 5.89619 7.49518 6.25053 8.69283C6.60487 9.89048 7.32413 10.9477 8.308 11.7171C6.44917 12.4567 4.85467 13.7364 3.73027 15.3911C2.60587 17.0458 2.00318 18.9995 2 21.0001V22.0001C2 22.2653 2.10536 22.5196 2.29289 22.7072C2.48043 22.8947 2.73478 23.0001 3 23.0001H21C21.2652 23.0001 21.5196 22.8947 21.7071 22.7072C21.8946 22.5196 22 22.2653 22 22.0001V21.0001C21.9975 19.0004 21.3959 17.0474 20.273 15.3928C19.1501 13.7382 17.5573 12.4579 15.7 11.7171V11.7171ZM8 7.00007C8 6.20895 8.2346 5.43559 8.67412 4.77779C9.11365 4.12 9.73836 3.60731 10.4693 3.30456C11.2002 3.00181 12.0044 2.92259 12.7804 3.07693C13.5563 3.23128 14.269 3.61224 14.8284 4.17165C15.3878 4.73106 15.7688 5.44379 15.9231 6.21971C16.0775 6.99564 15.9983 7.7999 15.6955 8.53081C15.3928 9.26171 14.8801 9.88642 14.2223 10.3259C13.5645 10.7655 12.7911 11.0001 12 11.0001C10.9391 11.0001 9.92172 10.5786 9.17157 9.8285C8.42143 9.07835 8 8.06094 8 7.00007ZM4 21.0001C4 18.8783 4.84285 16.8435 6.34315 15.3432C7.84344 13.8429 9.87827 13.0001 12 13.0001C14.1217 13.0001 16.1566 13.8429 17.6569 15.3432C19.1571 16.8435 20 18.8783 20 21.0001H4Z" fill="#B0ACB3"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_329_300">
                                    <rect width="24" height="24" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </span>
                        <span>Profil</span>
                    </a>
                </li>

                <li>
                    <button type="submit" class="btn btn-danger" >
                        <span class="dz-icon ">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16.65 3.10008C16.5318 3.04157 16.4033 3.00692 16.2717 2.9981C16.1401 2.98928 16.0081 3.00646 15.8831 3.04866C15.7582 3.09087 15.6428 3.15727 15.5435 3.24407C15.4442 3.33088 15.363 3.43639 15.3045 3.55458C15.246 3.67277 15.2114 3.80132 15.2025 3.9329C15.1937 4.06448 15.2109 4.19652 15.2531 4.32146C15.2953 4.4464 15.3617 4.5618 15.4485 4.66108C15.5353 4.76036 15.6408 4.84157 15.759 4.90008C17.4682 5.74788 18.8405 7.14857 19.6532 8.87467C20.4659 10.6008 20.6712 12.5509 20.2358 14.4084C19.8004 16.2659 18.7499 17.9217 17.2548 19.1069C15.7597 20.292 13.9079 20.937 12 20.937C10.0922 20.937 8.24035 20.292 6.74526 19.1069C5.25018 17.9217 4.19964 16.2659 3.76424 14.4084C3.32885 12.5509 3.53417 10.6008 4.34687 8.87467C5.15956 7.14857 6.5319 5.74788 8.24102 4.90008C8.47972 4.78192 8.6617 4.57379 8.74694 4.32146C8.83217 4.06913 8.81368 3.79327 8.69553 3.55458C8.57737 3.31588 8.36924 3.1339 8.11691 3.04866C7.86458 2.96343 7.58872 2.98192 7.35002 3.10008C5.23724 4.14875 3.54096 5.88079 2.5366 8.01498C1.53223 10.1492 1.27875 12.5602 1.81731 14.8566C2.35587 17.153 3.65485 19.2 5.50334 20.6651C7.35184 22.1302 9.64131 22.9275 12 22.9275C14.3587 22.9275 16.6482 22.1302 18.4967 20.6651C20.3452 19.2 21.6442 17.153 22.1827 14.8566C22.7213 12.5602 22.4678 10.1492 21.4635 8.01498C20.4591 5.88079 18.7628 4.14875 16.65 3.10008V3.10008Z" fill="#FF8484"/>
                                <path d="M12 13.0001C12.2652 13.0001 12.5196 12.8948 12.7071 12.7072C12.8947 12.5197 13 12.2654 13 12.0001V2.00012C13 1.73491 12.8947 1.48055 12.7071 1.29302C12.5196 1.10548 12.2652 1.00012 12 1.00012C11.7348 1.00012 11.4804 1.10548 11.2929 1.29302C11.1054 1.48055 11 1.73491 11 2.00012V12.0001C11 12.2654 11.1054 12.5197 11.2929 12.7072C11.4804 12.8948 11.7348 13.0001 12 13.0001Z" fill="#FF8484"/>
                            </svg>
                        </span>
                        <span class="text-white">Déconnexion</span>    
                    </button>
                </li>
                
            </form>
            @endauth

            @guest
            <li>
                <a class="nav-link" href="{{ route('register') }}">
                    <span class="dz-icon">
                        <i class="fas fa-user-plus"></i>
                    </span>
                    <span>S'inscrire</span>
                </a>
            </li>
            @endguest
        </ul>
        <div class="sidebar-bottom">
            <div class="dz-mode">
                <div class="theme-btn">
                    <i class="feather icon-sun sun"></i>
                    <i class="feather icon-moon moon"></i>
                </div>
            </div>
            <div class="app-info">
                <div class="app-info text-center">
                    <!-- Réseaux Sociaux -->
                    <div class="text-center mb-4">
                        <h6 class="fw-semibold mb-3">Suivez-nous</h6>
                        <div class="d-flex justify-content-center flex-wrap gap-3">
                            <a href="https://www.facebook.com/ravit.benin" class="btn btn-info rounded-circle p-2 social-facebook" target="_blank" style="width: 40px; height: 40px;">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.tiktok.com/@ravit.benin" class="btn btn-dark rounded-circle p-2 social-tiktok" target="_blank" style="width: 40px; height: 40px;">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>
                </div>
            
                <!-- Informations de l'app (optionnel - vous pouvez le garder ou le supprimer) -->
                <div class="app-info text-center">
                    <h6 class="name mb-1">RaviT</h6>
                    <span class="ver-info text-muted small">Tous droits réservés - © {{ date('Y') }}</span>
                </div>
            </div>
        </div>
    </div>
<!-- Sidebar End -->