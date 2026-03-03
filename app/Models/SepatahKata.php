<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SepatahKata extends Model
{
    protected $fillable = [
        'nama',
        'jabatan',
        'judul',
        'isi',
        'foto',
    ];
}
