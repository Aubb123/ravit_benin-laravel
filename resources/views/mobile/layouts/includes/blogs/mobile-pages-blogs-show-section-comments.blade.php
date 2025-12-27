<!-- Section Commentaires -->
<div class="blog-comments-section mt-4">
    <div class="comments-header">
        <h5>
            <i class="fa fa-comments text-primary"></i> 
            Commentaires ({{ $blog->comments->where('etat', true)->count() }})
        </h5>
    </div>
    
    <div class="comments-container">
        @forelse($comments->sortByDesc('created_at') as $comment)
            @if($comment->user_id == getUserAuth()->id || $comment->etat == true)
                <div class="comment-item">
                    <div class="comment-header">
                        <div class="comment-user">
                            <div class="user-avatar">
                                <img src="{{ getImage($comment->user->path_img) }}" alt="">
                            </div>
                            <div class="user-info">
                                <h6 class="user-name">{{ $comment->user->fullname ?? $comment->user->name ?? 'Utilisateur' }}</h6>
                                <span class="comment-date">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="comment-actions">
                            <button class="btn-reply text-primary" onclick="showReplyForm('{{ $comment->token }}')">
                                <i class="fa fa-reply"></i> Répondre
                            </button>
                        </div>
                    </div>
                    <div class="comment-content">
                        <p>{{ Str::limit($comment->content, 150) }}</p>
                    </div>
                    <!-- Mettre les actions ici -->
                    <div class="comment-actions">
                        <a href="{{ route('mobile.comments.show', $comment->token) }}" class="btn-details text-primary ms-2">
                            <i class="fa fa-info-circle"></i> Voir plus
                        </a>
                    </div>
                    
                    <!-- Formulaire de réponse (masqué par défaut) -->
                    <div class="reply-form" id="reply-form-{{ $comment->token }}" style="display: none;">
                        <form action="{{ route('mobile.replies.store') }}" method="POST">
                            @csrf
                            
                            <div class="form-group">
                                <textarea class="form-control" name="content_reply_{{ $comment->token }}" placeholder="Votre réponse..." rows="2" required></textarea>
                                @error('content_reply_' . $comment->token) 
                                    <div class="text-danger">{{ $message }}</div> 
                                @enderror
                            </div>
                            <div class="reply-actions">
                                <button type="submit" class="btn btn-primary btn-sm">Répondre</button>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="hideReplyForm('{{ $comment->token }}')">Annuler</button>
                            </div>

                            <input type="hidden" name="comment_token_{{ $comment->token }}" value="{{$comment->token}}">
                            @error('comment_token_' . $comment->token) 
                                <div class="text-danger">{{ $message }}</div> 
                            @enderror
                        </form>
                    </div>
                    
                    <!-- Affichage des réponses (si vous implémentez la hiérarchie) -->
                    @if($comment->replys && $comment->replys->count() > 0)
                        <div class="comment-replies">
                            @foreach($comment->replys as $reply)
                                    
                                @include('mobile/layouts/includes/blogs/mobile-pages-blogs-show-section-replies')
                                    
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        @empty
            <div class="no-comments">
                <div class="empty-state">
                    <i class="fa fa-comments-o text-muted"></i>
                    <p>Aucun commentaire pour le moment</p>
                    <p class="text-muted">Soyez le premier à commenter cet article!</p>
                </div>
            </div>
        @endforelse

        {{ $comments->appends(request()->input())->links('vendor.pagination.bootstrap-4') }}

    </div>
    
    <!-- Formulaire d'ajout de commentaire -->
    <div class="add-comment-section mt-4">
        <div class="comment-form">
            <h6>Laisser un commentaire</h6>
            <form action="{{ route('mobile.comments.store') }}" method="post">
                @csrf

                <div class="form-group">
                    <textarea class="form-control" name="content" placeholder="Votre commentaire..." rows="3" required></textarea>
					@error('content') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i> &nbsp; Publier
                    </button>
                    <input type="hidden" name="token_blog" value="{{$blog->token}}">
					@error('token_blog') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function showReplyForm(token) {
        document.getElementById('reply-form-' + token).style.display = 'block';
        // Stocker dans sessionStorage quel formulaire est ouvert
        sessionStorage.setItem('openReplyForm', token);
    }
    
    function hideReplyForm(token) {
        document.getElementById('reply-form-' + token).style.display = 'none';
        // Supprimer de sessionStorage
        sessionStorage.removeItem('openReplyForm');
    }
    
    // Au chargement de la page, vérifier s'il y a des erreurs et maintenir le formulaire ouvert
    document.addEventListener('DOMContentLoaded', function() {
        // Vérifier s'il y a des erreurs de validation
        const hasErrors = document.querySelector('.text-danger');
        
        if (hasErrors) {
            // Trouver le formulaire avec erreur
            const errorElement = document.querySelector('.text-danger');
            const form = errorElement.closest('.reply-form');
            
            if (form) {
                // Maintenir le formulaire ouvert
                form.style.display = 'block';
                
                // Faire défiler vers le formulaire avec erreur
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            // Vérifier s'il y avait un formulaire ouvert avant la soumission
            const openFormToken = sessionStorage.getItem('openReplyForm');
            if (openFormToken) {
                const form = document.getElementById('reply-form-' + openFormToken);
                if (form) {
                    form.style.display = 'block';
                }
            }
        }
        
        // Nettoyer sessionStorage après le chargement
        sessionStorage.removeItem('openReplyForm');
    });
</script>