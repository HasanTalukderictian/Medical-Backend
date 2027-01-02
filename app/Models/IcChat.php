<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcChat extends Model
{
    protected $table = 'ic_chat';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
