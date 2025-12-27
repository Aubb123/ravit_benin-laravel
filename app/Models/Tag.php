<?php

namespace App\Models;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tag extends Model
{
    /** @use HasFactory<\Database\Factories\TagFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'token',
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];

    public function blogs()
    {
        return $this->morphedByMany(Blog::class, 'taggable');
    }

    // public function blogs(): HasMany
    // {
    //     return $this->hasMany(Blog::class, 'categorie_id');
    // }
}
