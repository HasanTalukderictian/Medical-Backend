<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LgHelp extends Model
{
    protected $table = 'lg_helps';
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];
}
