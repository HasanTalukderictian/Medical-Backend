<?php

namespace App\Models;

use App\Models\Concerns\TeleListItem;
use Illuminate\Database\Eloquent\Model;

class TeleStep extends Model
{
    use TeleListItem;

    public const MAX_ITEMS = 8;

    /** Step er chobi: kom pokkhe eto px */
    public const IMAGE_MIN = [600, 400];

    /** API te ei field gula jay (image alada: image_url) */
    public const DATA_FIELDS = ['title', 'text'];

    protected $fillable = ['title', 'text', 'image', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        // Step muchle tar chobi o muche
        static::deleted(function (TeleStep $step) {
            TeleSetting::deleteFile($step->image);
        });
    }
}
