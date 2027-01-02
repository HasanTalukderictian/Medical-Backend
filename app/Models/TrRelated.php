<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrRelated extends Model
{
    protected $table = 'tr_related';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
