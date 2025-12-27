<?php

namespace App\Models;

use App\Models\User;
use App\Models\OrderDeliverie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderCanceled extends Model
{
    /** @use HasFactory<\Database\Factories\OrderCanceledFactory> */
    use HasFactory;
    
    // Attributs assignables en masse
    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'description',
        'details',
        'order_deliverie_id',
        'order_id',
        'created_at',
        'updated_at',
    ];

    // Cast automatique de champs
    protected $casts = [
        'details' => 'array',
        'cancellation_date' => 'datetime',
    ];

    // 🔗 Relations

    /**
     * L'utilisateur concerné par l'annulation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * La commande annulée.
     */
    public function orderDeliverie(): BelongsTo
    {
        return $this->belongsTo(OrderDeliverie::class);
    }
    
}
