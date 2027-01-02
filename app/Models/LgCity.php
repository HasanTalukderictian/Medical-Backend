<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LgCity extends Model
{
    protected $table = 'lg_cities';
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];
}
