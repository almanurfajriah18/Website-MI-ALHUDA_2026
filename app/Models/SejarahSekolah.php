<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SejarahSekolah extends Model
{
    protected $fillable = [
        'title',
        'image',
        'images',
        'content',
    ];

    protected $casts = [
        'images' => 'array',
    ];
}
