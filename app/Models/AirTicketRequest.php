<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Website er "Request your flight" form theke asha request */
class AirTicketRequest extends Model
{
    /** Admin e status (prothom ta = notun request) */
    public const STATUSES = ['new', 'contacted', 'quoted', 'booked', 'cancelled'];

    public const TRIPS = ['round', 'oneway'];

    protected $table = 'air_ticket_requests';

    protected $fillable = [
        'trip', 'from_city', 'to_city', 'depart_date', 'return_date', 'travelers',
        'assist', 'name', 'phone', 'status', 'admin_note', 'ip',
    ];

    protected $casts = [
        'depart_date' => 'date:Y-m-d',
        'return_date' => 'date:Y-m-d',
        'travelers' => 'integer',
        'assist' => 'boolean',
    ];
}
