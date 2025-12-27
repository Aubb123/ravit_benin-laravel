<div class="col-12">
    <div class="card">

        <!-- Deux bouton (Éffectué un dépot) (Éffectué un retrait) -->
            <div class="card-body">
                <div class="d-flex gap-3 mb-4 flex-wrap">
                    {{--<a href="{{ route('mobile.deposits.pay.create') }}" class="btn btn-success btn-lg flex-fill">
                        <i class="fas fa-plus-circle me-2"></i>Effectuer un dépôt
                    </a>--}}
                    <a href="{{ route('mobile.withdrawals.pay.create') }}" class="btn btn-danger btn-lg flex-fill">
                        <i class="fas fa-minus-circle me-2"></i>Effectuer un retrait
                    </a>
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header " id="accord-2One" data-bs-toggle="collapse" data-bs-target="#collapse2One" aria-controls="collapse2One" aria-expanded="true" role="button">
                    <span class="accordion-header-text">Navigation bar</span>
                    <span class="accordion-header-indicator"></span>
                </div>
                <div id="collapse2One" class="collapse accordion__body show" aria-labelledby="accord-2One" data-bs-parent="#accordion-two">
                    <div class="card-body">
                        <ul class="list-group">
                            {{--<li class="list-group-item d-flex justify-content-between align-items-center">
                                <a href="{{ route('mobile.deposits.pay.index') }}">Liste des dépôts</a>
                                <span class="badge bg-primary rounded-pill">{{getUserAuth()->deposits()->where('destination', 'pay')->count()}}</span>
                            </li>--}}
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <a href="{{ route('mobile.withdrawals.pay.index') }}">Liste des retraits</a>
                                <span class="badge bg-primary rounded-pill">{{getUserAuth()->withdrawals()->where('from', 'pay')->count()}}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
    </div>	
</div>