<?php

namespace App\Models;

use App\Models\User;
use App\Models\Order;
use App\Models\DeliveryConfirmation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Deliverie extends Model
{
    /** @use HasFactory<\Database\Factories\DeliverieFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'status',
        'token',    
        'started_at',    
        'delivered_at',    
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

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function deliveryConfirmations(): HasMany 
    {
        return $this->hasMany(DeliveryConfirmation::class);
    }
}
