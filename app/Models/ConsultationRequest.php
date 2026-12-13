<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Website er "Request a free consultation" form theke asha request */
class ConsultationRequest extends Model
{
    public const STATUSES = ['new', 'contacted', 'booked', 'closed'];

    public const PER_PAGE = 10;

    protected $fillable = ['name', 'phone', 'specialty', 'status', 'admin_note', 'ip', 'handled_by'];

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
