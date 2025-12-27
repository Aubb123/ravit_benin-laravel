@extends('mobile/layouts/app')

@section('title')
    Reply/Edit/{{$replie->token}}
@endsection

@section('content')
        <!-- Formulaire de modification de réponse -->
        <div class="add-comment-section">
            <div class="comment-form">
                <h6>Modifier une réponse</h6>
                <form action="{{ route('mobile.replies.update', $replie->token) }}" method="post">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <textarea class="form-control" name="content_reply" placeholder="Votre réponse..." rows="3" required>{{ old('content_reply', $replie->content) }}</textarea>
                        @error('content_reply') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-paper-plane"></i> &nbsp; Sauvegarder
                        </button>
                    </div>
                </form>
            </div>
        </div>
@endsection