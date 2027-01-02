<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterpreterBooking extends Model
{
    protected $fillable = [
        'ref', 'name', 'phone', 'from_lang', 'to_lang', 'mode',
        'city', 'hospital', 'date', 'duration', 'female', 'notes',
        'status', 'admin_note',
    ];

    protected $casts = [
        'date' => 'date',
        'female' => 'boolean',
    ];
}
