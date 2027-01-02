<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LgJourney extends Model
{
    protected $table = 'lg_journey';
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];
}
