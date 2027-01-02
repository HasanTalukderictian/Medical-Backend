<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocalGuideBooking extends Model
{
    protected $fillable = [
        'ref', 'name', 'phone', 'city', 'language', 'plan', 'date',
        'days', 'hospital', 'female', 'guide', 'notes', 'status', 'admin_note',
    ];

    protected $casts = [
        'date' => 'date',
        'female' => 'boolean',
    ];
}
