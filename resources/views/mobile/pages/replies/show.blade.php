@extends('mobile/layouts/app')

@section('title')
    Reply/Show/{{$replie->token}}
@endsection

@section('content')
    <div class="dz-product-detail ">
        <div class="#">
            <h4 class="title">Détails de la réponse</h4>
        </div>
        
        <div class="#">
            <div class="comment-content" id="content">
                <h6>Contenu de la réponse:</h6>
                <p class="comment-excerpt">{!! $replie->content !!}</p>
            </div>
            <div class="comment-footer">
                <div class="author-section">
                    <div class="author-info mb-1">
                        <div class="author-avatar">
                            <img src="{{ getImage($replie->user->path_img) }}">
                        </div>
                        <div class="author-details">
                            <h6>{{ $replie->user->fullname ?? 'Utilisateur anonyme' }}</h6>
                            <p class="#">Publié le : {{ mb_convert_case(\Carbon\Carbon::parse($replie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</p>
                        </div>
                    </div>
                </div>

                @if($replie->user_id == getUserAuth()->id)
                <!-- Actions buttons -->
                <div class="comment-actions">
                    <div class="action-buttons">
                        <form class="d-flex" id="delete-form-{{$replie->token}}" action="{{ route('mobile.replies.destroy', $replie->token)}}" method="POST">
                            <a href="{{ route('mobile.replies.edit', $replie->token) }}" class="m-1 btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> &nbsp; Modifier
                            </a>

                            @csrf
                            @method('DELETE')
                            <button style="display: block" type="button" class="m-1 btn btn-danger btn-sm" onclick="showConfirmation('{{$replie->token}}', 'Êtes-vous sûr de vouloir supprimer cette réponse ?')">
                                <i class="fa fa-trash"></i> &nbsp; Supprimer
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                @if($replie->comment)
                <div class="related-blog mt-1">
                    <h6>Commentaire associé : </h6>
                    <div class="#">
                        <a href="{{ route('mobile.comments.show', $replie->comment->token) }}" class="text-decoration-none">
                            <div class="blog-preview">
                                <h6 class="blog-title text-primary">{{ $replie->comment->user->fullname }}</h6>
                                <p class="blog-excerpt">{!! Str::limit($replie->comment->content, 150, '...') !!}</p>
                            </div>
                        </a>
                    </div>
                </div>
                @endif

            </div>

        </div>
    </div>
@endsection