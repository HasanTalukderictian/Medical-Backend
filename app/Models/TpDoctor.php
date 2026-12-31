<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TpDoctor extends Model
{
    protected $table = 'tp_doctors';

    protected $fillable = [
        'slug', 'name', 'title', 'hospital_slug', 'dept_slug',
        'experience', 'languages', 'fee', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'languages'  => 'array',
        'is_active'  => 'boolean',
        'experience' => 'integer',
        'fee'        => 'integer',
    ];
}
