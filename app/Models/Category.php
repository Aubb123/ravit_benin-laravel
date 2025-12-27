<?php

namespace App\Models;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'token',
        'path_img',
        'description',
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class, 'categorie_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'categorie_id');
    }

}
