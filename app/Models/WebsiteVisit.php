<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteVisit extends Model
{
    protected $fillable = [
        'date',
        'count',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
