<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriePoint extends Model
{
    /** @use HasFactory<\Database\Factories\HistoriePointFactory> */
    use HasFactory;

    protected $fillable = [
        'token',
        'user_id',
        'admin_id',
        'points',
        'amount_fcfa',
        'conversion_rate',
        'type',
    ];

    // Relation avec l'utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
