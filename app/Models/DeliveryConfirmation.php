<?php

namespace App\Models;

use App\Models\Deliverie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryConfirmation extends Model
{
    /** @use HasFactory<\Database\Factories\DeliveryConfirmationFactory> */
    use HasFactory;

    protected $fillable = [
        'deliverie_id',
        'code_order',
        'verification',
        'token',
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];

    public function deliverie(): BelongsTo
    {
        return $this->belongsTo(Deliverie::class);
    }
}
