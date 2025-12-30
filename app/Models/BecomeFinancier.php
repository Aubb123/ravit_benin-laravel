<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BecomeFinancier extends Model
{
    /** @use HasFactory<\Database\Factories\BecomeFinancierFactory> */
    use HasFactory;
    
    protected $fillable = [
        'token',
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',

        'proposed_amount',
        'request_reason',   
        'status',

        'created_at',
        'updated_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
