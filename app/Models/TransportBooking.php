<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBooking extends Model
{
    protected $fillable = [
        'ref', 'trip', 'patient', 'phone', 'city', 'hospital',
        'pickup', 'drop', 'date', 'time', 'flight',
        'mobility', 'vehicle', 'companions', 'notes',
        'status', 'admin_note',
    ];

    protected $casts = [
        'date' => 'date',
        'companions' => 'integer',
    ];
}
