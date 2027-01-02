<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcHelp extends Model
{
    protected $table = 'ic_helps';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
