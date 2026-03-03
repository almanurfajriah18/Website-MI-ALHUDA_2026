<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'status',
        'category',
        'published_at',
        'image',
        'images',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'images' => 'array',
    ];
}
