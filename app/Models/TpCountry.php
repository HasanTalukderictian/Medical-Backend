<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TpCountry extends Model
{
    protected $table = 'tp_countries';

    protected $fillable = [
        'slug', 'name', 'code', 'flag', 'note', 'flight', 'visa',
        'factor', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'factor'    => 'float',
    ];
}
