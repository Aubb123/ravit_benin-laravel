<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSupplier extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSupplierFactory> */
    use HasFactory;

    protected $fillable = [
        'unit_price',
        'token',
        'supplier_id',
        'product_id',
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];
}
