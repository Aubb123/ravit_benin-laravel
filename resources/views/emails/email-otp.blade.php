@extends('emails/app')

@section('content')

    <tr>
        <td bgcolor="#ffffff" style="padding: 30px 40px;">
            <h2 style="margin-top: 0; color: #e63946;">🎉 Bienvenue sur RaviT !</h2>
            <p style="font-size: 16px; color: #333333;">
                <strong>Félicitations {{$user->fullname ?? 'Cher utilisateur'}} !</strong>
            </p>
            <p style="font-size: 16px; color: #333333;">
                Votre inscription sur <strong>{{config('app.name')}}</strong> a été réalisée avec succès. 
            </p>
            
            <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #e63946;">
                <h3 style="margin: 0 0 10px; color: #e63946; font-size: 18px;">Code de confirmation</h3>
                <p style="font-size: 14px; color: #666; margin: 0 0 15px;">
                    Pour activer votre compte, veuillez utiliser le code suivant dans l'application :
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

            <p style="font-size: 14px; color: #666; border-top: 1px solid #eee; padding-top: 15px; margin-top: 25px;">
                <strong>Besoin d'aide ?</strong><br>
                Si vous rencontrez des difficultés ou avez des questions, n'hésitez pas à nous contacter via l'application ou par email.
            </p>
        </td>
    </tr>

@endsection