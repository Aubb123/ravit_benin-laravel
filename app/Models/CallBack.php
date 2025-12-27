<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CallBack extends Model
{
    /** @use HasFactory<\Database\Factories\CallBackFactory> */

    use HasFactory;

    protected $fillable = [
        'financialTransactionId',
        'externalId',
        'amount',
        'currency',
        'payer',
        'payerMessage',
        'payeeNote',
        'status',
        'reason',
        'type',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
}
