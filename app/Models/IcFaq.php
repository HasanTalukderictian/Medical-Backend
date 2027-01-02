<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcFaq extends Model
{
    protected $table = 'ic_faqs';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
