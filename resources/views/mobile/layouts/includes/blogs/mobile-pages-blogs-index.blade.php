<div class="title-bar">
    <h5 class="title">Actualités </h5>
    @if(request()->routeIs('mobile.blogs.index'))
        <a href="{{ route('mobile.index') }}">RaviT</a>
    @endif
</div>
<p>Découvrez nos articles sur l'alimentation, les conseils nutritionnels et les astuces pour bien manger au quotidien.</p>
<div class="chat-list mb-4">
    <ul id="myList mb-3">
        @forelse($blogs as $blog)
            <li><hr>
                <a href="{{ route('mobile.blogs.show', $blog->token) }}" class="list-items">	
                    <div class="dz-media">
                        <img src="{{ getImage($blog->path_img) }}" alt="">
                    </div>
                    <div class="list-content">
                        <h6 class="title">{{ Str::limit($blog->title, 50) }}</h6>
                        <span class="dz-text">{{ Str::limit(strip_tags($blog->content), 200) }}</span>
                        <div class="dz-status">
                            <span class="item-time">
                                <i class="feather icon-clock me-1"></i>
                                {{ $blog->time_read }} min de lecture
                            </span>
                            <span class="item-views">
                                <i class="feather icon-eye me-1"></i>
                                {{ $blog->views }} vues
                            </span>
                        </div>
                    </div>
                </a>
            </li>
        
        @empty
            <li><hr>
                <div class="text-center py-4"> 
                    <span>Aucun article trouvé pour le moment.</span>
                </div>
            </li>
        @endforelse

        @if(request()->routeIs('mobile.blogs.index'))
            {{ $blogs->appends(request()->input())->links('vendor.pagination.bootstrap-4') }}
        @endif
    </ul>
</div>