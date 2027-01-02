<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcLanguage extends Model
{
    protected $table = 'ic_languages';
    protected $guarded = [];
    protected $casts = [
        'is_main' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
