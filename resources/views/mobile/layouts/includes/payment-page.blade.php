@php

    $session_payment = session('session_payment');

@endphp

<!-- Header -->
<div class="card-header # d-flex justify-content-between align-items-center py-3">
    <h5 class="mb-0 fw-semibold">Autoriser le paiement</h5>
    <button type="button" class="btn-close btn-close-white" aria-label="Close"></button>
</div>

<!-- Body -->
<div class="card-body p-4 text-center #">
    <!-- Icon -->
    <div class="mb-4">
        <div class="bg-secondary rounded-3 d-inline-flex align-items-center justify-content-center position-relative" style="width: 80px; height: 80px;">
            <div class="bg-warning text-dark rounded-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                <i class="fas fa-comment-dots fs-5"></i>
            </div>
        </div>
        <!-- Triangle pointer -->
        <div class="d-flex justify-content-center mt-2">
            <div class="bg-secondary" style="width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-top: 8px solid #6c757d;"></div>
        </div>
    </div>
    
    <!-- Step 1 -->
    <div class="d-flex align-items-center mb-3 text-start">
        <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 24px; height: 24px; min-width: 24px;">
            <small class="fw-bold">1</small>
        </div>
        <div>
            <p class="mb-1 #-50">Recevez une invite sur votre numéro de mobile</p>
            <div class="d-flex align-items-center">
                <span class="bg-warning text-dark px-2 py-1 rounded-2 me-2 small fw-semibold">MTN</span>
                <span class="#">: {{ $session_payment['phone'] }} </span>
            </div>
        </div>
    </div>
    
    <!-- Step 2 -->
    <div class="d-flex align-items-center mb-4 text-start">
        <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 24px; height: 24px; min-width: 24px;">
            <small class="fw-bold">2</small>
        </div>
        <div>
            <p class="mb-1 #-50">Autoriser le paiement</p>
            <h4 class="mb-0 # fw-bold"> {{ $session_payment['amount'] }} XOF</h4>
        </div>
    </div>
    
    <!-- Timer -->
    {{--<div class="d-flex align-items-center justify-content-center mb-4 #-50">
        <i class="fas fa-clock me-2"></i>
        <small>Veuillez terminer le paiement dans les</small>
        <span class="# fw-bold ms-2">07 : 42</span>
    </div>--}}
    
    @if(Route::currentRouteName() == 'mobile.payments.pay_now')
        <div class="row">
            <div class="col-12 d-flex justify-content-center mb-3">
                <div class="col-12 me-2">
                    <a href="{{ route('mobile.orders.checkMtn.second', $session_payment['uuidString']) }}" class="btn btn-info w-100 py-2 fw-semibold">
                        J'ai autorisé le paiement
                    </a>
                </div>
            </div>
        </div>
    @elseif(Route::currentRouteName() == 'mobile.dashboard.transactions.create')
        <div class="row">
            <div class="col-12 d-flex justify-content-center mb-3">
                <div class="col-12 me-2">
                    <a href="{{ route('mobile.dashboard.transactions.checkMtn', $session_payment['uuidString']) }}" class="btn btn-info w-100 py-2 fw-semibold">
                        J'ai autorisé le paiement
                    </a>
                </div>
            </div>
        </div>
    @else
        {{-- Premier commande du client --}}
        <div class="row">
            <div class="col-12 d-flex justify-content-center mb-3">
                <div class="col-12 me-2">
                    <a href="{{ route('mobile.orders.checkMtn', $session_payment['uuidString']) }}" class="btn btn-info w-100 py-2 fw-semibold">
                        J'ai autorisé le paiement
                    </a>
                </div>
            </div>
        </div>
    @endif

</div>