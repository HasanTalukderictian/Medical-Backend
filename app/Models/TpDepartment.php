<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TpDepartment extends Model
{
    protected $table = 'tp_departments';

    protected $fillable = [
        'slug', 'name', 'sub', 'icon', 'examples',
        'cost_min', 'cost_max', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'examples'  => 'array',
        'is_active' => 'boolean',
        'cost_min'  => 'integer',
        'cost_max'  => 'integer',
    ];
}
