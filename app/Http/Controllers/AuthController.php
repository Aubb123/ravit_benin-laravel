<?php

namespace App\Http\Controllers;

use DateTime;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Subscribe;
use Illuminate\View\View;
use App\Mail\EmailPassword;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\EmailResetToken;
use App\Models\EmailResetOtpCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use App\Mail\EmailOtpCodePasswordForgot;

class AuthController extends Controller
{
    // Fonction système de connexion, inscription, déconnexion ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Fonction système de connexion, inscription, déconnexion ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Fonction système de connexion, inscription, déconnexion ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Fonction système de connexion, inscription, déconnexion ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Fonction système de connexion, inscription, déconnexion ///////////////////////////////
    public function register(): View
    {
        return view('auth/email/register');
    }

    public function register_store(Request $request): RedirectResponse
    {
        $validatedData =  $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required','string','min:8','max:25'],
            'password_confirmation' => ['required', 'string', 'min:8', 'max:25', 'same:password'],
            'referral_code' => ['nullable', 'string', 'max:255', 'exists:users,referral_code'],
            'sign_agree_check' => ['required', 'accepted'],
        ]);

        // Il y a un code de parrainage
        if ($validatedData['referral_code']) {
            $referrer = User::where('referral_code', $validatedData['referral_code'])->first();
            if (!$referrer) {
                return redirect()->back()->with('error', "Code de parrainage invalide");
            }
        }else{
            // Récupérer le premier utilisateur par défaut (par exemple, l'administrateur)
            $referrer = User::where('id', 2)->first(); // Compte TOKPO Fabrice
        }

        $token = Str::random(10);
        while(User::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        $user = User::create([
            'token' => $token,
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role_id' => 4,  // Pour les utilisateurs SIMPLE ('Client')
            'user_id' => $referrer ? $referrer->id : null,
            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);

        Auth::login($user);

        //Fonction de vérification et d'envoie de l'e-mail de confirmation de compte
        $otp_code = sendEmailOtpCode($user);

        return redirect()->route('mobile.index')->with('success', "Inscription réussie. Un e-mail de confirmation a été envoyé à votre adresse.");

    }

    public function login(): View
    {
        return view('auth/email/login');
    }

    public function login_store(Request $request): RedirectResponse
    {
        $validatedData =  $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'exists:users,email'],
            'password' => ['required','string','min:8','max:25'],
        ]);
        
        // Vérifier si l'utilisateur existe
        $user = User::where('email', $validatedData['email'])->first();
        
        if (!$user) {
            return redirect()->back()->with('error', "Utilisateur non trouvé");
        }

        // Vérifier le mot de passe
        if (!Hash::check($validatedData['password'], $user->password)) {
            return redirect()->back()->with('error', "Mot de passe incorrect");
        }

        Auth::login($user);

        return redirect()->intended(route('mobile.index', absolute: false))->with('success', "Connecté avec succès");
    }

    public function logout(Request $request): RedirectResponse
    {

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Function d'activation de compte ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function d'activation de compte ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function d'activation de compte ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function d'activation de compte ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function d'activation de compte ///////////////////////////////
    public function email_verifie_use_otp(): View|RedirectResponse
    {
        $user = getUserAuth();
        if($user && $user->email_verified_at == null){
            $user = User::where('id', $user->id)->firstOrFail();
            if($user){
                return view('auth/email/verify-use-otp', compact('user'));
            }else{
                return abort('404');
            }
        }else{
            $user_email_verified_at =  Carbon::parse($user->email_verified_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY à HH:mm:ss');
            return redirect()->route('mobile.index')->with('success', "Votre compte est actif depuis le : $user_email_verified_at");
        }
    }
    
    public function email_resend(Request $request): RedirectResponse
    {
        $user = $request->user();
        if($user && $user->email_verified_at == null){
            //Fonction de vérification et d'envoie de l'e-mail de confirmation de compte
            $link = sendEmailOtpCode($user);

            return redirect()->back()->with('success', "Code envoyé à l'adresse suivante : $user->email ");
        }else{
            $user_email_verified_at =  Carbon::parse($user->email_verified_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY à HH:mm:ss');
            return redirect()->route('mobile.index')->with('success', "Votre compte est actif depuis le : $user_email_verified_at");
        }
    }

    public function email_change(Request $request): RedirectResponse
    {
        $user = getUserAuth(); // Récupérer l'utilisateur authentifié
        if($user && $user->email_verified_at == null){

            $request->validate([
                'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            ]);

            //Récupérer l'email de l'utilisateur connecter avant mise à jour des nouvelles données en base de donner
            $old_user_email = $user->email;

            if($request->email !== $old_user_email){
                //Modifier les informations de l'utilisateurs directement dans la table User
                $user->email = $request->email;
                $user->updated_at = getDateTime();
                $user->save();
            }
            
            //Si l'email de l'utilisateur stocké dans $user est différentes de l'email stocké dans $old_user alors -->
            if($user->email !== $old_user_email){
                $user->email_verified_at = null;
                $user->save();

                //Fonction de vérification et d'envoie de l'e-mail de confirmation de compte
                sendEmailOtpCode($user);

                return redirect()->back()->with('success', "Votre adresse e-mail a été modifiée. Un e-mail de confirmation a été envoyé à : $user->email");
            }

            return redirect()->back();
        }else{
            $user_email_verified_at =  Carbon::parse($user->email_verified_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY à HH:mm:ss');
            return redirect()->route('mobile.index')->with('success', "Votre compte est actif depuis le : $user_email_verified_at");
        }
    }

    public function email_confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'otp-code' => ['required', 'string', 'size:6'],
        ]);
        
        $otpCode = $request->input('otp-code');
        $user = $request->user();

        // Rechercher le code OTP
        $otpRecord = EmailResetOtpCode::orderBy('id', 'DESC')->where('user_id', $user->id)->where('otp_code', $otpCode)->first();

        if (!$otpRecord) {
            return back()->withErrors([
                'otp-code' => 'Code invalide ou utilisateur non trouvé',
            ]);
        }

        if($otpRecord->otp_code !== $otpCode){
            return redirect()->back()->with('error', 'Code invalide');
        }

        if($otpRecord->use == true){
            return redirect()->back()->with('error', 'Code déjà utilisé');
        }

        $expiresAt = new DateTime($otpRecord->reset_token_expires_at); 
        if (new DateTime(getDateTime()) > $expiresAt) {
            return redirect()->back()->with('error', 'Code expiré');
        }

            // Marquer le code comme utilisé
            $otpRecord->use = true;
            $otpRecord->updated_at = getDateTime();
            $otpRecord->save();

            // Activer le compte utilisateur
            $user->email_verified_at = getDateTime();
            $user->updated_at = getDateTime();
            $user->save();

            return redirect()->route('mobile.index')->with('success', 'Votre adresse e-mail a été vérifiée avec succès.');
    }


    // Function liée au système de mot de passe oublié ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function liée au système de mot de passe oublié ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function liée au système de mot de passe oublié ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function liée au système de mot de passe oublié ///////////////////////////////////////////////////
    public function forgot_password(): View
    {
        return view('auth/password/forgot-password');
    }

    public function forgot_password_send_link(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'email' => ['required', 'email', 'exists:users,email']
        ]);
        
        $user = User::where('email', $validatedData['email'])->first();

        if($user){
            
            // Génération du token
            $token = Str::random(64);

            // Génération du token
            $token = Str::random(10);
            while (DB::table('password_reset_tokens')->where('token', $token)->exists()) {
                $token = Str::random(10);
            }

            // Génération du code OTP pour l'inscription
            $otp_code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            // Vérification de l'unicité (adapter le nom de la table selon votre structure)
            while (EmailResetOtpCode::where('otp_code', $otp_code)->exists()) {
                $otp_code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            }
            
            DB::table('password_reset_tokens')->insert([
                'email' => $user->email, 
                'token' => $token, 
                'otp_code' => $otp_code, 
                'use' => false,
                'reset_token_expires_at' => getDateTimeAddMinutes(),
                'user_id' => $user->id,
                'created_at' => getDateTime(), 
                'updated_at' => getDateTime(), 
            ]);
                        
            // Récupérer l'email de l'utilisateur 
            $email = $user->email;
            
            // dd($otp_code);
            Mail::to($email)->send(new EmailOtpCodePasswordForgot($user, $otp_code));

            return redirect()->route('forgot.password.verify.otp', $user->token)->with('success', "Veuillez entrer le code envoyé à l'adresse suivante : $user->email");

        }else{
            return redirect()->back()->with('error', "E-mail incorrect");
        }
    }

    public function forgot_password_verify_otp($token): View|RedirectResponse
    {
        
        $user = User::where('token', $token)->firstOrFail();

        if($user && $user->email){
            // dd($user, $token);
            return view('auth/password/forgot-password-verify-otp', compact('user'));
        }else{
            return redirect()->back()->with('error', "Utilisateur non trouvé");
        }
    }

    public function forgot_password_verify_otp_store(Request $request, $token): View|RedirectResponse
    {
        $user = User::where('token', $token)->firstOrFail();

        if($user && $user->email){

            $validatedData =  $request->validate([
                'otp_code' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
            ]);
            
            $verification = DB::table('password_reset_tokens')->orderBy('id', 'DESC')->where('email', $user->email)->first();

            if($verification && $verification->otp_code == $validatedData['otp_code']){

                if($verification->use == false){

                    // Convertir la chaîne de date en objet DateTime
                    $reset_token_expires_at = new DateTime($verification->reset_token_expires_at);
                    

                    if($verification->email == $user->email && $reset_token_expires_at >= new DateTime(getDateTime()) ){

                        $otp_code = $validatedData['otp_code'];
                        
                        return redirect()->route("forgot.password.edit.new.password", ['token' => $user->token, 'otp_code' => $otp_code]);
                            
                    } else { 
                        return redirect()->route("login")->with('error', 'Code expiré');
                    }

                }else{  
                    return redirect()->route("login")->with('info', "Code déjà utilisé");
                }

            } else { 
                return redirect()->route("forgot.password")->with('error', 'Code incorrect');
            }

        }else{
            return redirect()->back()->with('error', "Utilisateur non trouvé");
        }
    }

    public function forgot_password_edit_new_password($token, $otp_code): View|RedirectResponse
    {
        $verification = DB::table('password_reset_tokens')->orderBy('id', 'DESC')->where('otp_code', $otp_code)->firstOrFail();

        $user = User::where('token', $token)->firstOrFail();

        if($verification && $user){

            if($verification->email == $user->email){

                if($verification->use == false){

                    // Convertir la chaîne de date en objet DateTime
                    $reset_token_expires_at = new DateTime($verification->reset_token_expires_at);
                    

                    if($verification->email == $user->email && $reset_token_expires_at >= new DateTime(getDateTime()) ){
                
                        return view('auth/password/forgot-password-edit-new-password', compact('otp_code', 'token'));

                    } else { 
                        return redirect()->route("login")->with('error', 'Code expiré');
                    }

                }else{  
                    return redirect()->route("login")->with('info', "Code déjà utilisé");
                }

            }else{
                return abort('404');
            }

        }else{
            return abort('404');
        }

    }

    public function forgot_password_update_new_password(Request $request, $token): RedirectResponse
    {
        // Validation adaptée à votre formulaire
        $validatedData = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:25'],
            'password_confirmation' => ['required', 'string', 'min:8', 'max:25', 'same:password'],
            'otp_code' => ['required', 'string', 'size:6'],
            'token' => ['required', 'string'],
        ]);

        // Récupérer l'utilisateur via le token
        $user = User::where('token', $token)->first();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Utilisateur non trouvé');
        }

        // Vérifier le token de réinitialisation dans password_reset_tokens
        $verification = DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->where('otp_code', $validatedData['otp_code'])
            ->where('use', false)
            ->where('reset_token_expires_at', '>', new DateTime(getDateTime()))
            ->orderBy('id', 'DESC')
            ->first();

        if (!$verification) {
            return redirect()->back()->with('error', 'Code OTP invalide, expiré ou déjà utilisé');
        }

        // Mettre à jour le mot de passe
        $user->password = Hash::make($validatedData['password']);
        $user->updated_at = getDateTime();
        $user->save();

        // Marquer le token OTP comme utilisé
        DB::table('password_reset_tokens')->where('id', $verification->id)->update([
            'use' => true,
            'updated_at' => getDateTime(),
        ]);

        return redirect()->route('login')->with('success', 'Mot de passe modifié avec succès');
    }

    // Compte bloqué fonction
    public function account_blocked(Request $request): View|RedirectResponse
    {
        
        $user = getUserAuth();

        if($user && $user->etat == false){
            $user = User::where('id', $user->id)->where('etat', false)->first();
            if($user){
                // Déconnecter l'utilisateur de la plateforme
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return view('auth/account-blocked');
            }else{
                return abort('404');
            }
        }else{
            return redirect()->route('mobile.index');
        }
    }

}
