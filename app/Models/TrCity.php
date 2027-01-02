<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrCity extends Model
{
    protected $table = 'tr_cities';
    protected $guarded = [];
    protected $casts = [
        'hospitals' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
