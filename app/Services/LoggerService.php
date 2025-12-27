<?php

namespace App\Services;

use App\Models\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class LoggerService
{
    /**
     * Log une action dans la base de données
     *
     * @param string $action
     * @param string|null $description
     * @return void
     */

    public static function log(array $data, string $type): void
    {
        // Convertir les données en JSON
        $action = 'Suppression';
        $ip = request()->ip(); // Bonne façon d’obtenir l’IP
        $user = Auth::user();

        // Log dans la base
        Log::create([
            'action' => $action,
            'type' => $type,
            'data' => $data,
            'ip' => $ip,
            'user_id' => $user?->id,
            'token' => Str::random(10),
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);
    }
}
