<?php
use Carbon\Carbon;
use App\Models\User;

use App\Mail\EmailConfirm;
use App\Mail\EmailOtpCode;
use Illuminate\Support\Str;
use App\Models\EmailResetToken;
use App\Models\EmailResetOtpCode;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use App\Helpers\Mobile\MobileHelper;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

if (!function_exists('getDateTime')) {
    function getDateTime()
    {
        // $date = Carbon::now();
        $date = Carbon::now()->addHours(1);
        return $date;
    }
}

if (!function_exists('getDateTimeAddMinutes')) {
    function getDateTimeAddMinutes()
    {
        $date = now()->addMinutes(70);
        return $date;
    }
}

if (!function_exists('getEnvFolder')) {
    function getEnvFolder()
    {
        return App::environment('local') ? 'storage/' : 'public/storage/';
    }
}

if (!function_exists('getUserAuth')) {
    function getUserAuth()
    {
        if(auth()->check()){
            $user = auth()->user();
            if($user){
                return $user;
            }else{
                return null;
            }
        } 
    }
}

// Génération du token stylisé au format XXX-MM-YYYY-xxxxxxx
// Fonction qui permet de générer des tokens
if (!function_exists('generateToken')) {
    function generateToken($label)
    {
        $currentMonth = getDateTime()->format('m');
        $currentYear = getDateTime()->format('Y');
        $randomPart = rand(100000, 999999); // 7 caractères aléatoires

        $token = "$label-{$currentMonth}-{$currentYear}-{$randomPart}";

        return $token;
    }
}

// AuthController.php
if (!function_exists('sendEmailOtpCode')) {
    function sendEmailOtpCode($user){
        if ($user->email_verified_at) {
            $user_email_verified_at =  Carbon::parse($user->email_verified_at)->locale('fr_FR')->isoFormat('D MMMM YYYY à HH:mm:ss');
            return redirect()->route('frontend.index')->with('success', "Votre compte est déjà actif depuis le $user_email_verified_at");
        } else {
            // Génération du token
            $token = Str::random(10);
            while (EmailResetOtpCode::where('token', $token)->exists()) {
                $token = Str::random(10);
            }

            // Génération du code OTP pour l'inscription
            $otp_code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            // Vérification de l'unicité (adapter le nom de la table selon votre structure)
            while (EmailResetOtpCode::where('otp_code', $otp_code)->exists()) {
                $otp_code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            }

            EmailResetOtpCode::create([
                'email' => $user->email, 
                'token' => $token, 
                'otp_code' => $otp_code, 
                'reset_token_expires_at' => getDateTimeAddMinutes(),
                'use' => false,
                'user_id' => $user->id,
                'created_at' => getDateTime(), 
                'updated_at' => getDateTime(), 
            ]);
            
            // Récupérer l'email de l'utilisateur 
            $email = $user->email;
            
            // dd($otp_code);
            Mail::to($email)->send(new EmailOtpCode($user, $otp_code));

            return $otp_code;

        }
    }
}

if (!function_exists('pathDefaultUsers')) {
    function pathDefaultUsers()
    {
        $path_img = 'mobile/others/all/users/images/default.jpg';
        return $path_img;
    }
}

// Recherche et retourne le chemin des images suivie du domaine sur laquelle l'image a été trouver
if (!function_exists('getImage')) {
    function getImage($imagePath)
    { 
        // Vérifier d'abord dans le storage local
        if (Storage::disk('public')->exists($imagePath)) {
            return Storage::url($imagePath);
        }

        // dd($imagePath, Storage::disk('public')->exists($imagePath), Storage::url($imagePath));

        // Domaines externes à vérifier
        $domains = [
            get_dashboardDomains(),
        ];
        
        // Vérifier sur chaque domaine externe
        foreach ($domains as $domain) {
            $externalUrl = $domain . getEnvFolder() . $imagePath;
        
            // dd($domains, $externalUrl);
            
            // $exists = Cache::remember($externalUrl, 3600, function () use ($externalUrl) {
            //     return checkExternalImageExists($externalUrl);
            // });
            
            // dd($externalUrl, $exists);
            
            return $externalUrl; // Retourne le chemin complet du domaine où l'image existe

            // if ($exists) {
            //     return $externalUrl; // Retourne le chemin complet du domaine où l'image existe
            // }
        }
        
        return null;
    }
}

if (!function_exists('checkExternalImageExists')) {
    function checkExternalImageExists($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return $httpCode == 200;
    }
}

if (!function_exists('get_dashboardDomains')) {
    function get_dashboardDomains()
    {
        // $domains = 'http://127.0.0.1:8001/';
        $domains = 'https://ravit.bj/';
        return $domains;
    }
}

// Function mobile ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////// Function mobile ////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////
if (!function_exists('destroy_function')) {
    function destroy_function($entity, string $type)
    {
        return MobileHelper::destroy_function($entity, $type);
    }
}

if (!function_exists('get_firstImg')) {
    function get_firstImg($entity)
    {
        return MobileHelper::get_firstImg($entity);
    }
}

// Calcule du prix de vente
if (!function_exists('getProductWeightedSalePriceInPack')) {
    function getProductWeightedSalePriceInPack($product)
    {
        return MobileHelper::getProductWeightedSalePriceInPack($product);
    }
}

// Calcule du prix d'achat
if (!function_exists('getProductWeightedPurchasePriceInPack')) {
    function getProductWeightedPurchasePriceInPack($product)
    {
        return MobileHelper::getProductWeightedPurchasePriceInPack($product);
    }
}

// Fonction qui permet de récupérer les différents jours de paiements (orders/index.blade.php et checkout/index.blade.php)
if (!function_exists('getNextFreeDeliveryDates')) {
    function getNextFreeDeliveryDates($orderDate = null)
    {
        return MobileHelper::getNextFreeDeliveryDates($orderDate);
    }
}

// Fonction qui permet d'enrégistrer la 1er livraison d'un client PaymentController 
if (!function_exists('get_firstOrderDeliverie')) {
    function get_firstOrderDeliverie($order, $orders)
    {
        return MobileHelper::get_firstOrderDeliverie($order, $orders);
    }
}

// Fonction qui permet d'enrégistrer la 2eme livraison d'un client PaymentController
if (!function_exists('get_secondOrderDeliverie')) {
    function get_secondOrderDeliverie($order, $orders)
    {
        return MobileHelper::get_secondOrderDeliverie($order, $orders);
    }
}

// Fontion qui permet de récupérer les produits commandées par comandes (dashboard/orders/index.blade.php)
if (!function_exists('get_productByOrder')) {
    function get_productByOrder($order)
    {
        return MobileHelper::get_productByOrder($order);
    }
}

// Fonction qui permet de faire la somme du montant du de l'utilisateur connecté
if (!function_exists('get_totalAmountDue')) {
    function get_totalAmountDue()
    {
        return MobileHelper::get_totalAmountDue();
    }
}

// Fontion qui permet de récupérer les produits à livré par comandes (dashboard/orderDeliveries/show.blade.php)
if (!function_exists('get_productByOrderDeliverie')) {
    function get_productByOrderDeliverie($order)
    {
        return MobileHelper::get_productByOrderDeliverie($order);
    }
}

// fonction qui permet de garder les traces des annulations de commandes
if (!function_exists('logOrderCancellation')) {
    function logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details = [])
    {
        return MobileHelper::logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
    }
}

// Fonction qui permet d'annuler une livraison non payer subventionner par la caution DashboardController.php
if (!function_exists('cancelOrderIfNotPaid')) {
    function cancelOrderIfNotPaid($orderDeliverie)
    {
        return MobileHelper::cancelOrderIfNotPaid($orderDeliverie);
    }
}

// Fonction qui permet d'annuler une livraison déjà payer
if (!function_exists('cancelOrderPaid')) {
    function cancelOrderPaid($orderDeliverie)
    {
        return MobileHelper::cancelOrderPaid($orderDeliverie);
    }
}

// Fonction qui permet de calculer le montant total de la commande avec les frais de livraison
if (!function_exists('calculateOrderTotalWithDelivery')) {
    function calculateOrderTotalWithDelivery($orders)
    {
        return MobileHelper::calculateOrderTotalWithDelivery($orders);
    }
}


    //---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    // MTN API
    // MTN API
    // MTN API  
    if (!function_exists('mtnBeninCharge')) {
        function mtnBeninCharge($telephone,$montant,$description,$devise='XOF')
        {
            return MobileHelper::mtnBeninCharge($telephone,$montant,$description,$devise='XOF');
        }
    }
    
    if (!function_exists('checkMtnPaiement')) {
        function checkMtnPaiement($uuid)
        {
            return MobileHelper::checkMtnPaiement($uuid);
        }
    }
    // MTN API
    // MTN API
    // MTN API
    //---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

    // Feda API
    // Feda API
    // Feda API
    if (!function_exists('fedaApiConfig')) {
        function fedaApiConfig()
        {
            return MobileHelper::fedaApiConfig();
        }
    }

    // Fonction de paiement
    if (!function_exists('getPayment')) {
        function getPayment($validatedData, $description, $callbackUrl)
        {
            return MobileHelper::getPayment($validatedData, $description, $callbackUrl);
        }
    }
    // Feda API
    // Feda API
    // Feda API

    //---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

    // Fonction qui permet de vérifier si les deux 'orderDeliveries' d'une commande sont à 'annuler' et que $order->status lui meme est à 'annuler'
    if (!function_exists('canCancelOrder')) {
        function canCancelOrder($order)
        {
            return MobileHelper::canCancelOrder($order);
        }
    }

    // Fonction qui permet de voir si il y a des commandes dont la date d'expiration est dépassée ou atteinte
    if (!function_exists('hasExpiredOrders')) {
        function hasExpiredOrders()
        {
            return MobileHelper::hasExpiredOrders();
        }
    }

    // Fonction qui permet de récupérer les informations des session cookies
    if (!function_exists('getSessionInfo')) {
        function getSessionInfo()
        {
            return MobileHelper::getSessionInfo();
        }
    }

    // Fonction qui permet de créer une commande en session
    if (!function_exists('createPendingOrder')) {
        function createPendingOrder($request, $orders)
        {
            return MobileHelper::createPendingOrder($request, $orders);
        }
    }

    // Fonction qui permet de créer une session de paiement
    if (!function_exists('createPaymentSession')) {
        function createPaymentSession($request, $validatedData, $transid, $description)
        {
            return MobileHelper::createPaymentSession($request, $validatedData, $transid, $description);
        }
    }


    
