<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrSetting extends Model
{
    protected $table = 'tr_settings';

    protected $guarded = [];

    protected $casts = [
        'route_items' => 'array',
        'book_points' => 'array',
    ];
}
