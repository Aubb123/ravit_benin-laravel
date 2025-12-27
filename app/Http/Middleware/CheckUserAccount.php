<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserAccount
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->check()){
            $user = auth()->user();
            if ($user->etat == true) {
                return $next($request);
            }else{
                // L'e-mail n'est pas vérifié, redirigez l'utilisateur vers la page de vérification
                return redirect()->route('account.blocked');
            }
        }else{
            return $next($request);
        }
    }
}
