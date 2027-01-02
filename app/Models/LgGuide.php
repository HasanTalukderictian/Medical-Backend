<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LgGuide extends Model
{
    protected $table = 'lg_guides';
    protected $guarded = [];
    protected $casts = [
        'languages' => 'array',
        'years' => 'integer',
        'rating' => 'float',
        'trips' => 'integer',
        'female' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
