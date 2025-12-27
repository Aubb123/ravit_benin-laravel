<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmailResetOtpCode extends Model
{
    /** @use HasFactory<\Database\Factories\EmailResetOtpCodeFactory> */
    use HasFactory;

    protected $fillable = [
        'email',
        'token',
        'otp_code',
        'use',
        'reset_token_expires_at',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
