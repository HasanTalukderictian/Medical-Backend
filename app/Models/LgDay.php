<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LgDay extends Model
{
    protected $table = 'lg_day';
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];
}
