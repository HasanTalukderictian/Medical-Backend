<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TpSetting extends Model
{
    protected $table = 'tp_settings';

    protected $fillable = [
        'hero_eyebrow', 'hero_title', 'hero_highlight', 'hero_text', 'hero_points',
        'contact_phone', 'contact_phone_link', 'contact_whatsapp',
        'notice_title', 'notice_text', 'trust',
    ];

    protected $casts = [
        'hero_points' => 'array',
        'trust'       => 'array',
    ];
}
