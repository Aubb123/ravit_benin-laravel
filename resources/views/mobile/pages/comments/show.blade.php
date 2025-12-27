@extends('mobile/layouts/app')

@section('title')
    comments/show/{{$comment->token}}
@endsection

@section('content')
    <div class="dz-product-detail ">
        <div class="#">
            <h4 class="title">Détails du commentaire</h4>
        </div>
        
        <div class="#">
            <div class="comment-content" id="content">
                <h6>Contenu du commentaire:</h6>
                <p class="comment-excerpt">{!! $comment->content !!}</p>
            </div>
            <div class="comment-footer">
                <div class="author-section">
                    <div class="author-info">
                        <div class="author-avatar">
                            <img src="{{ getImage($comment->user->path_img) }}" alt="">
                        </div>
                        <div class="author-details">
                            <h6>{{ $comment->user->fullname ?? 'Utilisateur anonyme' }}</h6>
                            <p class="#">Commenté le : {{ mb_convert_case(\Carbon\Carbon::parse($comment->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</p>
                        </div>
                    </div>
                </div>

                @if($comment->user_id == getUserAuth()->id)
                <!-- Actions buttons -->
                <div class="comment-actions mt-2">
                    <div class="action-buttons">
                        <form class="d-flex" id="delete-form-{{$comment->token}}" action="{{ route('mobile.comments.destroy', $comment->token)}}" method="POST">
                            <a href="{{ route('mobile.comments.edit', $comment->token) }}" class="m-1 btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> &nbsp; Modifier
                            </a>

                            @csrf
                            @method('DELETE')
                            <button style="display: block" type="button" class="m-1 btn btn-danger btn-sm" onclick="showConfirmation('{{$comment->token}}', 'Êtes-vous sûr de vouloir supprimer votre commentaire ?')">
                                <i class="fa fa-trash"></i> &nbsp; Supprimer
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                @if($comment->commentable)
                <div class="related-blog mt-2">
                    <h6>Article associé:</h6>
                    <div class="#">
                        <a href="{{ route('mobile.blogs.show', $comment->commentable->token) }}" class="text-decoration-none">
                            <div class="blog-preview">
                                <h6 class="blog-title text-primary">{{ $comment->commentable->title }}</h6>
                                <p class="blog-excerpt">{!! Str::limit($comment->commentable->content, 150, '...') !!}</p>
                            </div>
                        </a>
                    </div>
                </div>
                @endif

                @if($comment->replys->count() > 0)
                <div class="replies-section">
                    <h6>Réponses ({{ $comment->replys->count() }}):</h6>
                    <div class="replies-list">
                        @foreach($comment->replys as $reply)
                            
                            @include('mobile/layouts/includes/blogs/mobile-pages-blogs-show-section-replies')
                            
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

        </div>
    </div>

@endsection