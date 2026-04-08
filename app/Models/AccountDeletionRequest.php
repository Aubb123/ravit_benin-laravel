<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountDeletionRequest extends Model
{
    /** @use HasFactory<\Database\Factories\AccountDeletionRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fullname',
        'email',
        'phone',
        'reason',
        'status',
        'created_at',
        'updated_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
