<?php

namespace App\Models;

use App\Models\User;
use App\Models\Objet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
    /** @use HasFactory<\Database\Factories\ContactFactory> */
    use HasFactory;

    protected $fillable = [
        'fullname',
        'email',
        'phone',
        'message',
        'objet_id',    
        'user_id',    
        'token',    
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];
    
    public function objet(): BelongsTo
    {
        return $this->belongsTo(Objet::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
