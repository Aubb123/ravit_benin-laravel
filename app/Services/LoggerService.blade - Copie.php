<?php

namespace App\Services;

use App\Models\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Auth;

class LoggerService
{
    /**
     * Log une action dans la base de données
     *
     * @param string $action
     * @param string|null $description
     * @return void
     */

    public static function log(array $data): void
    {
        // Convertir les données en JSON
        $action = 'Suppression';
        $ip = request()->ip(); // Bonne façon d’obtenir l’IP
        $user = Auth::user();

        // Log dans la base
        Log::create([
            'action' => $action,
            'data' => $data,
            'ip' => $ip,
            'user_id' => $user?->id,
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);
    }
}
