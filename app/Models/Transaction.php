<?php

namespace App\Models;

use App\Models\User;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    /** @use HasFactory<\Database\Factories\TransactionFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'payment_method_id',
        'order_id',

        'transaction_id',
        'transaction_status',

        'transaction_type',

        'amount',
        'transaction_number', // Nullable
        'etat',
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

    public function typeTransaction(): BelongsTo 
    {
        return $this->belongsTo(TypeTransaction::class);
    }

    public function paymentMethod(): BelongsTo 
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function order(): BelongsTo 
    {
        return $this->belongsTo(Order::class);
    }

}
