@include('mobile/layouts/partials/start')

    @unless(in_array(Route::currentRouteName(), ['register', 'login', 'email.verifie.use-otp', 'forgot.password', 'account.blocked', 'forgot.password.verify.otp', 'forgot.password.edit.new.password', 'mobile.terms.and.conditions', 'mobile.privacy.policy']))
        <!-- Sidebar -->
        @include('mobile/layouts/partials/sidebar')
        <!-- Sidebar End -->
    @endunless 

    <!-- Nav Floting Start -->
    <div class="dz-nav-floting">

        @unless(in_array(Route::currentRouteName(), ['register', 'login', 'email.verifie.use-otp', 'forgot.password', 'account.blocked', 'forgot.password.verify.otp', 'forgot.password.edit.new.password', 'mobile.terms.and.conditions', 'mobile.privacy.policy']))
            <!-- Header -->
            @include('mobile/layouts/partials/header')
            <!-- Header -->
        @endunless

        <!-- Main Content Start -->
        <main class="page-content bg-white p-b60"> 
            <div class="container">

                <!-- Les messages d'alerte simple  -->        
                @include('messages')
                <!-- End  -->
                    
                <!-- Start Page-content -->
                @yield('content')
                <!-- End Page-content --> 
            </div>
        </main>

        @unless(in_array(Route::currentRouteName(), ['register', 'login', 'email.verifie.use-otp', 'forgot.password', 'account.blocked', 'forgot.password.verify.otp', 'forgot.password.edit.new.password', 'mobile.terms.and.conditions', 'mobile.privacy.policy']))
            <!-- Menubar -->
            @include('mobile/layouts/partials/footer_menubar')
            <!-- Menubar -->
        @endunless

    </div>

    <!-- Les messages d'alerte sweetalert2  -->
    @include('mobile/layouts/partials/messages')
    <!-- End  -->
    
@include('mobile/layouts/partials/end')
