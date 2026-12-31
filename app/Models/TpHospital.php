<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TpHospital extends Model
{
    protected $table = 'tp_hospitals';

    protected $fillable = [
        'slug', 'name', 'city', 'country_slug', 'depts',
        'rating', 'beds', 'factor', 'image', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'depts'     => 'array',
        'is_active' => 'boolean',
        'rating'    => 'float',
        'factor'    => 'float',
        'beds'      => 'integer',
    ];
}
