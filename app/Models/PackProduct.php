<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackProduct extends Model
{
    /** @use HasFactory<\Database\Factories\PackProductFactory> */
    use HasFactory;
     
    protected $fillable = [
        'pack_id',
        'product_id',
        'qty',
        'token',
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];
}
