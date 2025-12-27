@if($reply->user_id == getUserAuth()->id || $reply->etat == true)
    <div class="reply-item">
        <div class="reply-header">
            <div class="reply-user">
                <div class="user-avatar-small">
                    <img src="{{ getImage($reply->user->path_img) }}" alt="">
                </div>
                <div class="user-info">
                    <h6 class="user-name">{{ $reply->user->fullname ?? $reply->user->name ?? 'Utilisateur' }}</h6>
                    <span class="reply-date">{{ $reply->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
        <div class="reply-content">
            <p>{{ Str::limit($reply->content, 150) }}</p>
        </div>

        <div class="#">
            <a href="{{ route('mobile.replies.show', $reply->token) }}" class="btn-details text-primary">
                <i class="fa fa-info-circle"></i> Voir plus
            </a>
        </div>
    </div>
@endif
