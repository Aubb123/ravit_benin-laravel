<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function mobile_users_show(): View {
        $user = getUserAuth();
        return view('mobile/pages/users/show', compact('user'));
    }

    public function mobile_users_edit(): View {
        $user = getUserAuth();
        return view('mobile/pages/users/edit', compact('user'));
    }

    public function mobile_users_update(Request $request): RedirectResponse {

        $user = getUserAuth();

        // Validation des données du formulaire
        $validatedData = $request->validate([
            'fullname' => ['required', 'string','max:255'],
            'email' => ['required',  'string', 'email', 'max:100', 'unique:users,email,'. $user->id],
            'sexe' => ['required', 'in:homme,femme'],
            'path_img' => ['nullable', 'image', 'mimes:png,jpg', 'max:5000'],
            'phone' => ['required', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
        ], [
            'phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);

        if ($request->hasFile('path_img')) {
            // Générer un nom de fichier unique basé sur la date et l'heure
            $path_img = Str::random(50);
            $fileName = "image_du_" . getDateTime()->format('d_M_Y-H_i_s') . "_" . $path_img . "." . $validatedData['path_img']->getClientOriginalExtension();

            // Stocker le fichier avec le nouveau nom dans le dossier spécifié
            $filepath_img = Storage::disk('public')->putFileAs('mobile/others/all/users/images', $validatedData['path_img'], $fileName);

            if ($user->path_img && !Str::contains($user->path_img, 'default')) {
                if ($user->path_img && !Str::contains($user->path_img, 'backend')) {
                    Storage::disk('public')->delete($user->path_img);
                }
            }

        }else{
            $filepath_img = $user->path_img;
        }

        //Récupérer l'email de l'utilisateur
        $old_user_email = $user->email;

        // Mise à jour de l'utilisateur
        User::where('id', $user->id)->where('token', $user->token)->update([
            'fullname' => $validatedData['fullname'],
            'email' => $validatedData['email'],
            'sexe' => $validatedData['sexe'],
            'phone' => $validatedData['phone'],
            'path_img' => $filepath_img,
            'updated_at' => getDateTime(),
        ]);
        
        $user = User::where('id', $user->id)->where('token', $user->token)->firstOrFail();
    
        // Si l'email de l'utilisateur stocké dans $user est différentes de l'email stocké dans $old_user_email alors -->
        if($user->email !== $old_user_email){

            $user->email_verified_at = null;
            $user->updated_at = getDateTime();
            $user->save();

            //Fonction de vérification et d'envoie de l'e-mail de confirmation de compte
            $action_link = sendEmailVerification($user);

        }

        return redirect()->route('mobile.users.show')->with('success', 'Profil mis à jour avec succès');
    }

}
