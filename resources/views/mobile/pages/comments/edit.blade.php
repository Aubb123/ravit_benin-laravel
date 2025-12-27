@extends('mobile/layouts/app')

@section('title')
    Comments/Edit/{{$comment->token}}
@endsection

@section('content')
    <div class="blog-comments-section">
        <!-- Formulaire d'ajout de commentaire -->
        <div class="add-comment-section">
            <div class="comment-form">
                <h6>Modifier un commentaire</h6>
                <form action="{{ route('mobile.comments.update', $comment->token) }}" method="post">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <textarea class="form-control" name="content" placeholder="Votre commentaire..." rows="3" required>{{ old('content', $comment->content) }}</textarea>
                        @error('content') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-paper-plane"></i> &nbsp; Sauvegarder
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection