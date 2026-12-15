<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Website er contact form theke asha message */
class ContactMessage extends Model
{
    public const STATUSES = ['new', 'replied', 'closed'];

    public const PER_PAGE = 10;

    public const MESSAGE_MIN = 10;
    public const MESSAGE_MAX = 2000;

    protected $fillable = [
        'ref_code', 'name', 'phone', 'email', 'subject', 'message',
        'status', 'admin_note', 'ip', 'handled_by',
    ];

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /** "CON-7KQ2XM" er moto notun code (ager kono tar sathe mile na) */
    public static function newRefCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // O, 0, I, 1 nai (phone e bola shohoj)
        do {
            $code = 'CON-';
            for ($i = 0; $i < 6; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (static::where('ref_code', $code)->exists());

        return $code;
    }
}
