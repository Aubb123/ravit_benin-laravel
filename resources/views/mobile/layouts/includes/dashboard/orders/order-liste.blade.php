<div class="tab-pane fade active show" id="current-orders" role="tabpanel">
    @if($orders && $orders->count() > 0)
        <div class="row g-3">
            @foreach($orders as $order)
                <div class="col-12">
                    <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden">
                        
                        <!-- Barre de statut colorée -->
                        @if($order->payment_status == 'pending')
                            <div class="position-absolute top-0 start-0 w-100 bg-warning opacity-75" style="height: 4px;"></div>
                        @endif
                        @if($order->payment_status == 'in_progress')
                            <div class="position-absolute top-0 start-0 w-100 bg-info opacity-75" style="height: 4px;"></div>
                        @endif
                        @if($order->payment_status == 'paid')
                            <div class="position-absolute top-0 start-0 w-100 bg-success opacity-75" style="height: 4px;"></div>
                        @endif
                        @if($order->payment_status == 'cancelled')
                            <div class="position-absolute top-0 start-0 w-100 bg-danger opacity-75" style="height: 4px;"></div>
                        @endif

                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="card-title mb-2 fw-bold text-dark">
                                        <a href="{{ route('mobile.dashboard.orders.show', $order->token) }}" class="text-decoration-none text-dark">
                                            <i class="fa fa-receipt me-2 text-primary"></i>
                                            Commande N°{{$loop->iteration}} : #{{ $order->token }}
                                        </a>
                                    </h6>
                                    
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        
                                        @if($order->payment_status == 'pending')
                                            <span class="badge bg-warning bg-opacity-25 text-warning px-3 py-2 rounded-pill border border-warning border-opacity-25">
                                                <i class="fa fa-clock me-1"></i>
                                                En attente
                                            </span>
                                        @endif
                                        @if($order->payment_status == 'in_progress')
                                            <span class="badge bg-info bg-opacity-25 text-info px-3 py-2 rounded-pill border border-info border-opacity-25">
                                                <i class="fa fa-spinner me-1"></i>
                                                En cours
                                            </span>
                                        @endif
                                        @if($order->payment_status == 'paid')
                                            <span class="badge bg-success bg-opacity-25 text-success px-3 py-2 rounded-pill border border-success border-opacity-25">
                                                <i class="fa fa-check-circle me-1"></i>
                                                Payée
                                            </span>
                                        @endif
                                        @if($order->payment_status == 'cancelled')
                                            <span class="badge bg-danger bg-opacity-25 text-danger px-3 py-2 rounded-pill border border-danger border-opacity-25">
                                                <i class="fa fa-exclamation-triangle me-1"></i>
                                                Annulé
                                            </span>
                                        @endif

                                        <span class="badge bg-light text-muted px-3 py-2 rounded-pill border">
                                            <i class="fa fa-calendar me-1"></i>
                                            {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}
                                        </span>

                                        <div class="d-flex flex-column">
                                            <span class="text-muted small">Montant total</span>
                                            <span class="h5 mb-0 fw-bold text-primary">
                                                {{ $order->amount_total }} FCFA
                                            </span>
                                        </div> 

                                        <div class="d-flex flex-column">
                                            <span class="text-muted small">Montant payé</span>
                                            <span class="h5 mb-0 fw-bold text-success">
                                                {{ $order->amount_paid }} FCFA
                                            </span>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                
                                <!-- Si la commande a été entièrement peyée et que $order->paid_at !== afficher la date complete de paiement -->
                                @if($order->payment_status === 'paid' && $order->paid_at)
                                <span class="h6 mb-0 fw-bold text-success">
                                        <span class="text-muted small">Date de paiement complète : </span>
                                        {{ \Carbon\Carbon::parse($order->paid_at)->format('d/m/Y à H:i') }}
                                    </span>
                                @endif

                                <a href="{{ route('mobile.dashboard.orders.show', $order->token) }}"
                                    class="btn btn-primary btn-sm rounded-3 px-4 py-2 fw-semibold">
                                    <i class="fa fa-eye me-1"></i>
                                    Détails
                                </a>

                            </div>

                            @if($order->payment_status === 'pending' || $order->payment_status === 'in_progress')
                                <div class="mt-3 p-3 bg-warning bg-opacity-10 rounded-3 border border-warning border-opacity-25">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="fa fa-clock text-warning me-2"></i>
                                            <small class="text-warning fw-semibold">
                                                Échéance: {{ \Carbon\Carbon::parse($order->due_date)->format('d/m/Y à H:i') }}
                                            </small>
                                        </div>
                                        
                                        <!-- Compte à rebours -->
                                        <div class="countdown-timer" data-due-date="{{ $order->due_date }}">
                                            <div class="d-flex gap-2 align-items-center">
                                                <div class="text-center">
                                                    <div class="fw-bold text-warning countdown-days">--</div>
                                                    <small class="text-warning" style="font-size: 0.7rem;">JOURS</small>
                                                </div>
                                                <span class="text-warning">:</span>
                                                <div class="text-center">
                                                    <div class="fw-bold text-warning countdown-hours">--</div>
                                                    <small class="text-warning" style="font-size: 0.7rem;">H</small>
                                                </div>
                                                <span class="text-warning">:</span>
                                                <div class="text-center">
                                                    <div class="fw-bold text-warning countdown-minutes">--</div>
                                                    <small class="text-warning" style="font-size: 0.7rem;">MIN</small>
                                                </div>
                                                <span class="text-warning">:</span>
                                                <div class="text-center">
                                                    <div class="fw-bold text-warning countdown-seconds">--</div>
                                                    <small class="text-warning" style="font-size: 0.7rem;">SEC</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="m-2">
            {{ $orders->appends(request()->input())->links('vendor.pagination.bootstrap-4') }}
        </div>

    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border" 
                        style="width: 80px; height: 80px;">
                    <i class="fa fa-shopping-cart fa-2x text-muted"></i>
                </div>
            </div>
            <h5 class="text-dark mb-2">Aucune commande trouvée</h5>
            <p class="text-muted mb-4">Vous n'avez pas encore passé de commande.</p>
            <a href="{{ route('mobile.packs.index') }}" 
                class="btn btn-primary btn-lg rounded-3 px-4">
                <i class="fa fa-plus me-2"></i>
                Commander un pack
            </a>
        </div>
    @endif
</div>



@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countdownTimers = document.querySelectorAll('.countdown-timer');
            
            countdownTimers.forEach(timer => {
                const dueDate = new Date(timer.dataset.dueDate).getTime();
                const daysEl = timer.querySelector('.countdown-days');
                const hoursEl = timer.querySelector('.countdown-hours');
                const minutesEl = timer.querySelector('.countdown-minutes');
                const secondsEl = timer.querySelector('.countdown-seconds');
                
                const updateCountdown = () => {
                    const now = new Date().getTime();
                    const distance = dueDate - now;
                    
                    if (distance < 0) {
                        // Échéance dépassée
                        daysEl.textContent = '00';
                        hoursEl.textContent = '00';
                        minutesEl.textContent = '00';
                        secondsEl.textContent = '00';
                        
                        // Optionnel: changer les couleurs en rouge
                        timer.querySelector('.countdown-timer').classList.add('text-danger');
                        return;
                    }
                    
                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                    
                    daysEl.textContent = days.toString().padStart(2, '0');
                    hoursEl.textContent = hours.toString().padStart(2, '0');
                    minutesEl.textContent = minutes.toString().padStart(2, '0');
                    secondsEl.textContent = seconds.toString().padStart(2, '0');
                };
                
                // Mise à jour immédiate
                updateCountdown();
                
                // Mise à jour chaque seconde
                setInterval(updateCountdown, 1000);
            });
        });
    </script>
@endsection