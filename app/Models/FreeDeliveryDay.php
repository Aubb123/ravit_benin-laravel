<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreeDeliveryDay extends Model
{
    /** @use HasFactory<\Database\Factories\FreeDeliveryDayFactory> */
    use HasFactory;

    protected $fillable = [
        'month',
        'first_date',
        'second_date',
        'three_date',
        'for_date',
        'label',
    ];
}
