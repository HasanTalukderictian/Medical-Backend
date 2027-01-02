<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcPromise extends Model
{
    protected $table = 'ic_promises';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
