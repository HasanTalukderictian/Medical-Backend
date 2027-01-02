<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LgPlan extends Model
{
    protected $table = 'lg_plans';
    protected $guarded = [];
    protected $casts = [
        'items' => 'array',
        'price' => 'integer',
        'popular' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
