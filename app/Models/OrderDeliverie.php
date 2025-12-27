<?php

namespace App\Models;

use App\Models\Order;
use App\Models\OrderCanceled;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderDeliverie extends Model
{
    /** @use HasFactory<\Database\Factories\OrderDeliverieFactory> */
    use HasFactory;
        
    protected $fillable = [
        'numero',
        'order_id',
        'order_status',
	
        'transaction_id',
        'transaction_status',

        'first_delivery_date',
        'second_delivery_date',
        'third_delivery_date',
        'fourth_delivery_date',
        'delivery_date',
        'delivery_type',
        'delivery_address',
        'delivery_amount',

        'other_info',

        'code',
        'token',
        'created_at',
        'updated_at',
    ];

    /**
     * Relation : une livraison appartient à une commande.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function orderCanceled(): HasMany
    {
        return $this->hasMany(OrderCanceled::class);
    }

}
