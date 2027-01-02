<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrJourney extends Model
{
    protected $table = 'tr_journey';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
