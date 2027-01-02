<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrMobility extends Model
{
    protected $table = 'tr_mobility';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
