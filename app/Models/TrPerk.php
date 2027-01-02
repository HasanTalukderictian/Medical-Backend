<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrPerk extends Model
{
    protected $table = 'tr_perks';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
