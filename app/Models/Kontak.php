<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $fillable = [
        'address',
        'maps_embed_url',
        'maps_link',
        'phone',
        'whatsapp',
        'email',
        'socials',
    ];

    protected $casts = [
        'socials' => 'array',
    ];
}
