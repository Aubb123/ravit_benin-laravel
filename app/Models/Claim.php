<?php

namespace App\Models;

use App\Models\User;
use App\Models\Reward;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Claim extends Model
{
    /** @use HasFactory<\Database\Factories\ClaimFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reward_id',
        'status',
        'answerBureau',
        'token',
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

    public function reward(): BelongsTo 
    {
        return $this->belongsTo(Reward::class);
    }
}
