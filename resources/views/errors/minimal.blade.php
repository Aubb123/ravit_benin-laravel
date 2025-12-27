@include('mobile/layouts/partials/start')
    
	<!-- Preloader -->
    @include('mobile/layouts/partials/preloader')
    <!-- Preloader end-->

	<!-- Nav Floting Start -->
	<div class="dz-nav-floting">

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

	</div>

    <!-- Les messages d'alerte sweetalert2  -->
    @include('mobile/layouts/partials/messages')
    <!-- End  -->
	
@include('mobile/layouts/partials/end')
