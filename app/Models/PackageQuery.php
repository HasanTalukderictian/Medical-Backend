<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Website er Package query (enquiry) form theke asha request */
class PackageQuery extends Model
{
    public const PER_PAGE = 20;

    public const STATUSES = ['new', 'contacted', 'closed'];

    protected $table = 'package_queries';

    protected $fillable = [
        'ref_code', 'name', 'phone', 'package', 'budget', 'message',
        'status', 'admin_note', 'handled_by', 'ip',
    ];

    protected static function booted(): void
    {
        // Save hobar por id diye ref code: PKG-00001
        static::created(function (PackageQuery $q) {
            if (! $q->ref_code) {
                $q->ref_code = 'PKG-'.str_pad((string) $q->id, 5, '0', STR_PAD_LEFT);
                $q->saveQuietly();
            }
        });
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
