<?php

namespace App\Models;

use App\Models\Pack;
use App\Models\User;
use App\Models\Income;
use App\Models\Deliverie;
use App\Models\Transaction;
use App\Models\OrderCanceled;
use App\Models\OrderDeliverie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'pack_id',
        'user_id',
        'fullname',
        'email',
        //
        'is_customized',
        'order_contents',
        'phone',
        // 
        'amount_total',
        'amount_paid',
        'amount_refunded',
        // 
        'payment_status',
        'statut',
        // 
        'due_date', // Date limite de paiement
        'paid_at', // Date de paiement complète
        'token',
        // 
        'other_info',
        'notes',
        // 
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function orderDeliveries(): HasMany
    {
        return $this->hasMany(OrderDeliverie::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); 
    }

    public function pack(): BelongsTo
    {
        return $this->belongsTo(Pack::class); 
    }

    // Relation incomes avec les revenus
    public function incomes(): HasMany
    {
        return $this->hasMany(Income::class);
    }

    // Relation entre order et OrderCanceled
    public function orderCanceled(): HasMany
    {
        return $this->hasMany(OrderCanceled::class);
    }
}
