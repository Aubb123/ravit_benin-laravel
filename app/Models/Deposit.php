<?php

namespace App\Models;

use App\Models\User;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Deposit extends Model
{
    /** @use HasFactory<\Database\Factories\DepositFactory> */
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'transaction_status',
        'amount',
        'destination',
        'number_phone',
        'user_id',
        'payment_method_id',
        'token',
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class);
    }

    public function payment_method(): BelongsTo 
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}
