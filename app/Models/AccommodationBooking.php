<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Website form theke asha accommodation request */
class AccommodationBooking extends Model
{
    public const STATUSES = ['new', 'contacted', 'booked', 'closed'];

    public const MAX_GUESTS = 10;
    public const MAX_NIGHTS = 365;
    public const PER_PAGE = 10;

    protected $fillable = [
        'name', 'phone', 'city', 'stay_type', 'check_in', 'check_out', 'guests', 'notes',
        'status', 'admin_note', 'ip', 'handled_by',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'guests' => 'integer',
    ];

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function nights(): int
    {
        return $this->check_in && $this->check_out ? (int) $this->check_in->diffInDays($this->check_out) : 0;
    }
}
