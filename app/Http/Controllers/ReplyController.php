<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use App\Models\Comment;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ReplyController extends Controller
{
    // Function mobile ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function mobile ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////
    public function mobile_replies_store(Request $request): RedirectResponse
    {
        // Récupérer le token du commentaire à partir des données du formulaire
        $commentToken = null;
        $contentReply = null;
        
        // Parcourir les données pour trouver les champs avec token
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'comment_token_')) {
                $commentToken = $value;
                break;
            }
        }
        
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'content_reply_')) {
                $contentReply = $value;
                break;
            }
        }
        
        // Validation avec les vraies valeurs
        $validatedData = $request->validate([
            'comment_token_' . $commentToken => ['required', 'max:11', 'exists:comments,token'],
            'content_reply_' . $commentToken => ['required', 'string', 'min:2', 'max:1000'],
        ], [
            // Messages pour comment_token
            'comment_token_' . $commentToken . '.required' => 'Une erreur s\'est produite. Veuillez réessayer.',
            'comment_token_' . $commentToken . '.exists' => 'Le commentaire auquel vous tentez de répondre n\'existe plus.',
            
            // Messages pour content_reply
            'content_reply_' . $commentToken . '.required' => 'Veuillez saisir votre réponse avant de publier.',
            'content_reply_' . $commentToken . '.string' => 'Votre réponse doit être du texte valide.',
            'content_reply_' . $commentToken . '.min' => 'Votre réponse est trop courte. Minimum 2 caractères requis.',
            'content_reply_' . $commentToken . '.max' => 'Votre réponse est trop longue. Maximum 1000 caractères autorisés.',
        ]);

        $comment = Comment::where('token', $validatedData['comment_token_' . $commentToken])->firstOrFail();
        
        if($comment){
            if($comment->etat == true || $comment->user_id == getUserAuth()->id){ // Si le commentaire est approuvé ou  encore si c'est l'auteur qui veut s'auto-donner de réponse laisser faire
                //Si le commentaire existe et que le blog aussi existe
                if($comment && $comment->commentable){
                
                    $token = Str::random(10);
                    while(Reply::where('token', $token)->exists()) {
                        $token = Str::random(10);
                    }
                    
                    $replie = new Reply();
                    $replie->content = $validatedData['content_reply_' . $commentToken];
                    $replie->token = $token;
                    $replie->etat = false;
                    $replie->user_id = $request->user()->id;
                    $replie->created_at = getDateTime();
                    $replie->updated_at = getDateTime();
                    $comment->replys()->save($replie);

                    return redirect()->back()->with('success', 'Réponse envoyée avec succès !');

                }else{
                    return abort('404');
                }
            }else{
                return abort('404');
            }
        }
    }

    public function mobile_replies_show($token): View|RedirectResponse
    {
        $user = getUserAuth();

        $replie = Reply::where('token', $token)->firstOrFail();
    
        if($replie->comment){ // Verifier si le commentaire existe
            if($replie->comment->etat == true || $replie->comment->user_id == getUserAuth()->id){
                // Je verifie si le blog existe aussi
                if($replie->comment->commentable){
                        
                    if($replie->etat == true || $replie->user_id == getUserAuth()->id){
                        return view('mobile/pages/replies/show', compact('replie'));
                    }else{
                        return abort('404');
                    }

                }else{
                    return redirect()->back()->with('info', "Référence du commentaire auquel cette réponse est liée n'a pas été trouvé: 'blog' ");
                }
            }else{
                return abort('404');
            }
        }else{
            return abort('404');
        }
    }

    public function mobile_replies_edit($token): View|RedirectResponse
    {
        $user = getUserAuth();

        $replie = Reply::where('token', $token)->where('user_id', $user->id)->firstOrFail();
    
        if($replie->comment){ // Verifier si le commentaire existe
            if($replie->comment->etat == true || $replie->comment->user_id == $user->id){
                // Je verifie si le blog existe aussi
                if($replie->comment->commentable){
                        
                    if($replie->etat == true || $replie->user_id == $user->id){
                        return view('mobile/pages/replies/edit', compact('replie'));
                    }else{
                        return abort('404');
                    }

                }else{
                    return redirect()->back()->with('info', "Référence du commentaire auquel cette réponse est liée n'a pas été trouvé: 'blog' ");
                }
            }else{
                return abort('404');
            }
        }else{
            return abort('404');
        }
    }

    public function mobile_replies_update(Request $request, $token): RedirectResponse
    {
        $user = getUserAuth();
        $replie = Reply::where('user_id', $user->id)->where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'content_reply' => ['required', 'string', 'min:2', 'max:1000'],
        ]);
    
        if($replie->comment->etat == true || $replie->comment->user_id == $user->id){
            if($replie->etat == true || $replie->user_id == $user->id){
                if($replie->user_id == $user->id && $replie->comment && $replie->comment->commentable){
                    
                    $replie->content = $validatedData['content_reply'];
                    $replie->etat = false;
                    $replie->updated_at = getDateTime();
                    $replie->save();

                    return redirect()->route('mobile.replies.show', ['token' => $replie->token])->with('success', 'Réponse mise à jour avec succès !');

                }else{
                    return abort('404');
                }
            }else{
                return abort('404');
            }
        }else{
            return abort('404');
        }

    }

    public function mobile_replies_destroy($token): RedirectResponse
    {
        $user = getUserAuth();
        
        $replie = Reply::where('token', $token)->firstOrFail();

        if($replie->etat == true || $replie->user_id == $user->id){

            if($replie->user_id == $user->id && $replie->comment && $replie->comment->commentable){
                
                //Fonction de suppression
                destroy_function($replie, 'Réponse');
                            
                return redirect()->route('mobile.blogs.show', ['token' => $replie->comment->commentable->token])->with('success', 'Réponse supprimer avec succès');

            }else{
                return abort('404');
            }
            
        }else{
            return abort('404');
        }    

    }

}
