@extends('mobile/layouts/app')

@section('title')
    Blogs/Show/{{$blog->token}}
@endsection

@section('content')
    <div class="dz-product-preview bg-primary">
        <div class="swiper product-detail-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="dz-media">
                        <img src="{{ getImage($blog->path_img) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="blog-overlay-info">
            <div class="blog-category-badge">
                <span class="badge bg-white text-primary">{{ $blog->categorie->name ?? 'Article' }}</span>
            </div>
        </div>
    </div>
    
    <div class="dz-product-detail">
        <div class="dz-handle"></div>
        <div class="detail-content">
            <h4 class="title">{{ $blog->title }}</h4>
            <p class="blog-excerpt">{!! Str::limit($blog->content, 120, '...') !!} <a class="text-primary" href="#content">Lire plus</a></p>
        </div>
        
        <div class="dz-item-rating bg-success">
            <i class="fa fa-eye text-white"></i>
            <span class="ms-1">{{ $blog->views }} vues</span>
        </div>
        
        <div class="">
            <div class="dz-meta-items">
                <div class="blog-meta-info">
                    <div class="meta-item">
                        <i class="m-1 fa fa-clock-o text-primary"></i>
                        <span class="m-1 blog-excerpt">{{ $blog->time_read }} min de lecture</span>
                    </div>
                    <div class="meta-item">
                        <i class="m-1 fa fa-user text-primary"></i>
                        <span class="m-1 blog-excerpt">{{ $blog->user->fullname ?? 'Auteur' }}</span>
                    </div>
                    <div class="meta-item">
                        <i class="m-1 fa fa-comments text-primary"></i>
                        <span class="m-1 blog-excerpt">{{ $blog->comments->where('etat', true)->count() ?? 0 }} commentaire(s)</span>
                    </div>
                    <div class="meta-item">
                        <i class="m-1 fa fa-reply text-primary"></i>
                        <span class="m-1 blog-excerpt">{{ $blog->comments->sum(function ($comment) { return $comment->replys->count(); }) }} réponse(s)</span>
                    </div>
                    <div class="meta-item">
                        <i class="m-1 fa fa-calendar text-primary"></i>
                        <span class="m-1 blog-excerpt">{{ mb_convert_case(\Carbon\Carbon::parse($blog->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</span>
                    </div>
                </div>
            </div>
            
            <div class="blog-content" id="content">
                <p class="blog-excerpt">
                    {!! $blog->content !!}
                </p>
            </div>
            
            <div class="blog-footer">
                <div class="tags-section">
                    <h6>Tags:</h6>
                    <div class="tags-wrapper">
                        @foreach($blog->tags as $tag)
                        <span class="tag">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                </div>
                
                <div class="author-section mt-3">
                    <div class="author-info">
                        <div class="author-avatar">
                            <img src="{{ getImage($blog->user->path_img) }}" alt="">
                        </div>
                        <div class="author-details">
                            <h6>{{ $blog->user->fullname ?? 'Auteur' }}</h6>
                            <p class="text-muted">Publié le {{ mb_convert_case(\Carbon\Carbon::parse($blog->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</p>
                        </div>
                    </div>
                </div>

                @include('mobile/layouts/includes/blogs/mobile-pages-blogs-show-section-comments')

            </div>
        </div>
    </div>
@endsection