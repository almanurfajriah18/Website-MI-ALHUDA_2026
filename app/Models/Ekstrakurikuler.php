<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
        'days',
        'images',
        'image',
        'instagram_link',
    ];

    protected $casts = [
        'days' => 'array',
        'images' => 'array',
    ];
}
