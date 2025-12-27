@extends('mobile/layouts/app')

@section('title')
    Récompenses/Index
@endsection

@section('content')
<div class="title-bar">
    <h5 class="title">Récompenses</h5>
    @if(request()->routeIs('mobile.rewards.index'))
        <a href="{{ route('mobile.index') }}">RaviT</a>
    @endif
</div>
<p>Découvrez les récompenses que vous pouvez gagner en atteignant vos objectifs de commandes. Plus vous commandez, plus vous gagnez !</p>
<div class="chat-list mb-4">
    <ul id="myList mb-3">
        @forelse($rewards as $reward)
            <li><hr>
                <a href="{{ route('mobile.rewards.show', $reward->token) }}" class="list-items">	
                    <div class="dz-media">
                        <img src="{{ getImage($reward->path_img) }}" alt="{{ $reward->label }}">
                    </div>
                    <div class="list-content">
                        <h6 class="title">{{ $reward->label }}</h6>
                        <span class="dz-text">{{ Str::limit($reward->description, 100) }}</span>
                        <div class="dz-status">
                            <span class="item-time">
                                <i class="feather icon-target me-1"></i>
                                {{ number_format($reward->condition, 0, ',', ' ') }} FCFA
                            </span>
                            <span class="item-views">
                                <i class="feather icon-{{ $reward->etat ? 'check-circle text-success' : 'x-circle text-muted' }} me-1"></i>
                                {{ $reward->etat ? 'Disponible' : 'Indisponible' }}
                            </span>
                        </div>
                    </div>
                </a>
            </li>
        
        @empty
            <li><hr>
                <div class="text-center py-4"> 
                    <span>Aucune récompense disponible pour le moment.</span>
                </div>
            </li>
        @endforelse

        @if(request()->routeIs('mobile.rewards.index'))
            {{ $rewards->appends(request()->input())->links('vendor.pagination.bootstrap-4') }}
        @endif
    </ul>
</div>
@endsection