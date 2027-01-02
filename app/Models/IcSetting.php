<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcSetting extends Model
{
    protected $table = 'ic_settings';
    protected $guarded = [];
    protected $casts = [
        'lang_points' => 'array',
        'book_points' => 'array',
    ];
}
