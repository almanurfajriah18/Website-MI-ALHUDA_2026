<?php

namespace App\Models;  // Pastikan namespace ini

use Illuminate\Database\Eloquent\Model;

class SaranaPrasarana extends Model  // Pastikan nama class sama
{
    protected $table = 'sarana_prasaranas'; // Optional: jika nama tabel beda
    
    protected $fillable = [
        'name',
        'short_description',
        'description',
        'image',
        'images',
    ];

    protected $casts = [
        'images' => 'array',
    ];
}
