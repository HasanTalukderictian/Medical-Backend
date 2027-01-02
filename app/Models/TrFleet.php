<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrFleet extends Model
{
    protected $table = 'tr_fleet';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
