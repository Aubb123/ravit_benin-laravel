<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Supplier extends Model
{
    /** @use HasFactory<\Database\Factories\SupplierFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'notes',
        'token',
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];


    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_suppliers')->withPivot('unit_price')->withTimestamps();;
    }
}
