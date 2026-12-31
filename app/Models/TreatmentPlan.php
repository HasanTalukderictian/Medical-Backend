<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TreatmentPlan extends Model
{
    protected $fillable = [
        'ref', 'needs', 'country', 'hospital', 'doctor',
        'est_min', 'est_max', 'patient_name', 'phone', 'email',
        'age', 'travel', 'contact_by', 'message', 'reports',
        'status', 'admin_note',
    ];

    protected $casts = [
        'reports' => 'array',
        'est_min' => 'integer',
        'est_max' => 'integer',
        'age'     => 'integer',
    ];
}
