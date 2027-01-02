<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcCity extends Model
{
    protected $table = 'ic_cities';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
