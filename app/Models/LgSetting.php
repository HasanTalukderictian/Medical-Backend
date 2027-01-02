<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LgSetting extends Model
{
    protected $table = 'lg_settings';
    protected $guarded = [];
    protected $casts = [
        'float_langs' => 'array',
        'book_points' => 'array',
    ];
}
