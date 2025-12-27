<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    // Function mobile ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function mobile ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////

    public function mobile_comments_store(Request $request): RedirectResponse
    {
        $validatedData = request()->validate([
            'token_blog' => ['required', 'string', 'exists:blogs,token'],
            'content' => ['required', 'string', 'min:2', 'max:1500'],
        ]);

        $blog = Blog::where('token', $validatedData['token_blog'])->where('etat', true)->firstOrFail();

        if($blog){

            $token = Str::random(10);
            while(Comment::where('token', $token)->exists()) {
                $token = Str::random(10);
            }
            
            $comment = new Comment();
            $comment->content = $validatedData['content'];
            $comment->user_id = $request->user()->id;
            $comment->token = $token;
            $comment->etat = false; // FALSE == Commentaire masqué TRUE = Commentaire démasqué
            $comment->created_at = getDateTime();
            $comment->updated_at = getDateTime();
            $blog->comments()->save($comment);

            // Redirection ou traitement supplémentaire après l'enregistrement du commentaire
            return redirect()->route('mobile.blogs.show', ['token' => $comment->commentable->token])->with('success', 'Commentaire effectué avec succès !');

        }else{
            return redirect()->back()->with('error', 'Blog non trouvée');
        }

    }

    public function mobile_comments_show($token): View|RedirectResponse
    {
        $comment = Comment::where('token', $token)->firstOrFail();

        if($comment && $comment->etat == true || $comment->user_id == getUserAuth()->id){
            if($comment->commentable){
                return view('mobile/pages/comments/show', compact('comment'));
            }else{
                return redirect()->back()->with('info', "Référence du commentaire non trouvé: 'blog', 'formation', ou 'chapitre' ");
            }
        }else{
            return abort('404');
        }    
    }

    public function mobile_comments_edit($token): View|RedirectResponse
    {
        $user = getUserAuth();
        $comment = Comment::where('token', $token)->where('user_id', $user->id)->firstOrFail();

        if($comment && $comment->etat == true || $comment->user_id == getUserAuth()->id){
            if($comment->commentable && $comment->user_id == $user->id){
                return view('mobile/pages/comments/edit', compact('comment'));
            }else{
                return abort('404');
            }
        }else{
            return abort('404');
        }
    }

    public function mobile_comments_update(Request $request, $token): RedirectResponse
    {
        $user = getUserAuth();
        $comment = Comment::where('token', $token)->where('user_id', $user->id)->firstOrFail();

        if($comment && $comment->etat == true || $comment->user_id == getUserAuth()->id){

            $validatedData = request()->validate([
                'content' => ['required', 'string', 'min:2', 'max:1500'],
            ]);

            if($comment->user_id == $user->id){
                
                $comment->content = $validatedData['content'];
                $comment->etat = false; // 0 == Le commentaire n'est pas visible par le public 1 = le commentaire est visible par le public
                $comment->updated_at = getDateTime();
                $comment->save();

                return redirect()->route('mobile.comments.show', ['token' => $comment->token])->with('success', 'Commentaire mis à jour avec succès !');

            }else{
                return redirect()->back()->with('error', 'Vous n\'etes pas l\'auteur de ce commentaire');
            }
            
        }else{
            return abort('404');
        }
    }

    public function mobile_comments_destroy($token): RedirectResponse
    {
        $user = getUserAuth();     
        $comment = Comment::where('token', $token)->firstOrFail();

        if($comment && $comment->etat == true || $comment->user_id == getUserAuth()->id){

            if($comment->user_id == $user->id){

                // Vérifier si aucune réponse n'est liée au commentaire
                if($comment->replys->count() > 0){
                    return redirect()->back()->with('warning', "Impossible de supprimer ce commentaire car elle est associé déjà à une ou des réponses");
                }

                //Fonction de suppression
                destroy_function($comment, 'Commentaire');
                
                return redirect()->route('mobile.blogs.show', ['token' => $comment->commentable->token])->with('success', 'Commentaire supprimer avec succès');

            }else{
                return redirect()->back()->with('error', 'Vous n\'etes pas l\'auteur de ce commentaire');
            }
            
        }else{
            return abort('404');
        }            
    }
}
