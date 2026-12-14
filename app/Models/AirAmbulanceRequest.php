<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Website er "Air ambulance request" form theke asha request */
class AirAmbulanceRequest extends Model
{
    public const URGENCIES = ['emergency', '48h', 'planned'];

    public const STATUSES = ['new', 'contacted', 'completed', 'cancelled'];

    public const PER_PAGE = 10;

    protected $fillable = [
        'ref_code', 'name', 'phone', 'from_location', 'to_location',
        'service_id', 'service', 'urgency', 'notes',
        'status', 'admin_note', 'ip', 'handled_by',
    ];

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /** "AA-7KQ2XM" er moto notun code (ager kono tar sathe mile na) */
    public static function newRefCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // O, 0, I, 1 nai (phone e bola shohoj)
        do {
            $code = 'AA-';
            for ($i = 0; $i < 6; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (static::where('ref_code', $code)->exists());

        return $code;
    }
}
