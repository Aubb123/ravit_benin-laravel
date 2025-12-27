<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    /** @use HasFactory<\Database\Factories\RoleFactory> */
    use HasFactory;

    protected $fillable = [
        'label',
        'token',
        'description',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'id'
    ];

    // Relation établir entre la table "ROLES" et la table "USERS" un rôle peut être associé à plusieurs utilisateurs
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
