<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrFaq extends Model
{
    protected $table = 'tr_faqs';
    protected $guarded = [];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
