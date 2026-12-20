<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Website er Pick & Drop form theke asha booking */
class PickDropBooking extends Model
{
    public const PER_PAGE = 20;

    /** Admin e status (prothom ta = notun booking) */
    public const STATUSES = ['new', 'confirmed', 'assigned', 'completed', 'cancelled'];

    public const TRIPS = ['pickup', 'drop', 'round'];

    /* City ar vehicle list ekhon admin theke ashe: PickDropPage::cityValues() / vehicleValues() */

    public const MAX_PASSENGERS = 6;

    protected $table = 'pick_drop_bookings';

    protected $fillable = [
        'ref_code', 'trip', 'name', 'phone', 'city', 'flight', 'travel_date', 'travel_time',
        'place', 'passengers', 'vehicle', 'wheelchair',
        'status', 'driver_name', 'driver_phone', 'fare', 'admin_note', 'handled_by', 'ip',
    ];

    protected $casts = [
        'travel_date' => 'date:Y-m-d',
        'passengers' => 'integer',
        'wheelchair' => 'boolean',
        'fare' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        // Save hobar por id diye ref code: PD-00001
        static::created(function (PickDropBooking $b) {
            if (! $b->ref_code) {
                $b->ref_code = 'PD-'.str_pad((string) $b->id, 5, '0', STR_PAD_LEFT);
                $b->saveQuietly();
            }
        });
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
