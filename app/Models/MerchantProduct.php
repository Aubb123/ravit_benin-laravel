<?php

namespace App\Models;

use App\Models\MerchantApplication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MerchantProduct extends Model
{
    /** @use HasFactory<\Database\Factories\MerchantProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'path_img',
        'merchant_application_id',
    ];

    public function merchantApplication(): BelongsTo
    {
        return $this->belongsTo(MerchantApplication::class);
    }

}
