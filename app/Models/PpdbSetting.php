<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PpdbSetting extends Model
{
    protected $fillable = [
        'brochure',
        'google_form_link',
        'requirements',
        'requirements_online',
        'requirements_offline',
        'steps',
        'steps_online',
        'steps_offline',
        'closing_active',
        'closing_title',
        'closing_message',
        'online_open',
        'offline_open',
        'closing_title_online',
        'closing_message_online',
        'closing_title_offline',
        'closing_message_offline',
        'closing_title_both',
        'closing_message_both',
    ];

    protected $casts = [
        'closing_active' => 'boolean',
        'online_open' => 'boolean',
        'offline_open' => 'boolean',
    ];

    public function waves(): HasMany
    {
        return $this->hasMany(PpdbWave::class)->orderBy('sort_order');
    }
}
