<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Website er "Book your appointment" form theke asha booking */
class DoctorAppointment extends Model
{
    public const TYPES = ['in-person', 'online'];

    public const STATUSES = ['new', 'confirmed', 'completed', 'cancelled'];

    public const PER_PAGE = 10;

    protected $fillable = [
        'ref_code', 'type', 'specialty', 'country', 'preferred_date',
        'name', 'age', 'phone', 'email', 'notes',
        'status', 'admin_note', 'ip', 'handled_by',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'age' => 'integer',
    ];

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /** "DA-7KQ2XM" er moto notun code (ager kono tar sathe mile na) */
    public static function newRefCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // O, 0, I, 1 nai (phone e bola shohoj)
        do {
            $code = 'DA-';
            for ($i = 0; $i < 6; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (static::where('ref_code', $code)->exists());

        return $code;
    }
}
