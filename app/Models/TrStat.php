<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrStat extends Model
{
    protected $table = 'tr_stats';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
