<?php

namespace App\Models;

use App\Models\User;
use App\Models\MerchantProduct;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MerchantApplication extends Model
{
    /** @use HasFactory<\Database\Factories\MerchantApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'token',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'business_name',
        'business_description',
        'business_address',
        'years_experience',
        'admin_notes',
        'rejection_reason',
        'terms_accepted',
        'reviewed_by',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function products(): HasMany
    {
        return $this->hasMany(MerchantProduct::class);
    }

}
