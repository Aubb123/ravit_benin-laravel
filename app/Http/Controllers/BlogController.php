<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    // Function mobile ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function mobile ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////
    public function mobile_blogs_index(): View
    {
        $blogs = Blog::where('etat', true)->paginate(10);
        return view('mobile/pages/blogs/index', compact('blogs'));
    }

    public function mobile_blogs_show($token): View
    {
        $blog = Blog::where('etat', true)->where('token', $token)->firstOrFail();
        
        // $comments = $blog->comments()->paginate(2);
        $comments = $blog->comments()->where(function ($query) {
            $query->where('etat', true) // Tous les commentaires avec etat = true (de tous les utilisateurs)
                ->orWhere('user_id', auth()->id()); // // OU tous les commentaires de l'utilisateur connecté (true ou false)
        })->orderBy('created_at', 'desc') // Optionnel: ordonner par date
        ->paginate(10);

        // Vérifier si le blog a déjà été vu par l'utilisateur
        if (!session()->has(getUserAuth()->fullname . '_blog_viewed_' . $blog->id)) {
            // Incrémenter le compteur de vues
            $blog->increment('views');
            // Marquer ce blog comme vu par cet utilisateur dans la session
            session([getUserAuth()->fullname . '_blog_viewed_' . $blog->id => true]);
        }

        return view('mobile/pages/blogs/show', [
            'blog' => $blog,
            'comments' => $comments,
        ]);
    }
}
