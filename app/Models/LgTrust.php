<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LgTrust extends Model
{
    protected $table = 'lg_trust';
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];
}
