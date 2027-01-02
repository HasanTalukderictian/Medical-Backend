<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LgFaq extends Model
{
    protected $table = 'lg_faqs';
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];
}
