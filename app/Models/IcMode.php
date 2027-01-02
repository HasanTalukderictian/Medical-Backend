<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcMode extends Model
{
    protected $table = 'ic_modes';
    protected $guarded = [];
    protected $casts = [
        'points' => 'array',
        'price' => 'integer',
        'popular' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
