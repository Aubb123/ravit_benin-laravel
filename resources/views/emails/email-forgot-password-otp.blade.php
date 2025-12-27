@extends('emails/app')

@section('content')

    <tr>
        <td bgcolor="#ffffff" style="padding: 30px 40px;">
            <h2 style="margin-top: 0; color: #e63946;">🔐 Réinitialisation de mot de passe</h2>
            <p style="font-size: 16px; color: #333333;">
                <strong>Bonjour {{ $user->fullname ?? 'Cher utilisateur' }} !</strong>
            </p>
            <p style="font-size: 16px; color: #333333;">
                Vous avez demandé la réinitialisation de votre mot de passe sur <strong>{{config('app.name')}}</strong>.
                Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet email.
            </p>
            
            <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #e63946;">
                <h3 style="margin: 0 0 10px; color: #e63946; font-size: 18px;">Code de réinitialisation</h3>
                <p style="font-size: 14px; color: #666; margin: 0 0 15px;">
                    Utilisez le code suivant pour réinitialiser votre mot de passe :
                </p>
                <div style="text-align: center; margin: 20px 0;">
                    <span style="background-color: #e63946; color: #ffffff; padding: 15px 30px; font-size: 20px; font-weight: bold; border-radius: 8px; letter-spacing: 2px; display: inline-block;">
                        {{ $otp_code }}
                    </span>
                </div>
                <p style="font-size: 12px; color: #999; margin: 10px 0 0; text-align: center;">
                    <strong>⏰ Ce code expire dans 10 minutes</strong>
                </p>
            </div>

            <!-- Instructions d'utilisation -->
            <div style="background-color: #fff3cd; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107;">
                <h4 style="margin: 0 0 8px; color: #856404; font-size: 16px;">📱 Comment procéder :</h4>
                <ol style="margin: 0; padding-left: 20px; color: #856404; font-size: 14px;">
                    <li>Ouvrez l'application {{config('app.name')}}</li>
                    <li>Allez sur la page de connexion</li>
                    <li>Cliquez sur "Mot de passe oublié ?"</li>
                    <li>Entrez votre e-mail</li>
                    <li>Saisissez le code ci-dessus</li>
                    <li>Créez votre nouveau mot de passe</li>
                </ol>
            </div>

            <!-- Sécurité -->
            <div style="background-color: #d1ecf1; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #bee5eb;">
                <h4 style="margin: 0 0 8px; color: #0c5460; font-size: 16px;">🛡️ Sécurité :</h4>
                <p style="margin: 0; color: #0c5460; font-size: 14px;">
                    Pour votre sécurité, ce code ne peut être utilisé qu'une seule fois. 
                    Si vous n'avez pas demandé cette réinitialisation, contactez-nous immédiatement.
                </p>
            </div>

            <p style="font-size: 14px; color: #666; border-top: 1px solid #eee; padding-top: 15px; margin-top: 25px;">
                <strong>Besoin d'aide ?</strong><br>
                Si vous rencontrez des difficultés ou avez des questions, n'hésitez pas à nous contacter via l'application ou par email à support@ravit.bj
            </p>
        </td>
    </tr>

@endsection