<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrService extends Model
{
    protected $table = 'tr_services';
    protected $guarded = [];
    protected $casts = [
        'points' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
