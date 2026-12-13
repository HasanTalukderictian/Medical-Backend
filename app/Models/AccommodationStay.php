<?php

namespace App\Models;

use App\Models\Concerns\AccommodationListItem;
use Illuminate\Database\Eloquent\Model;

class AccommodationStay extends Model
{
    use AccommodationListItem;

    public const MAX_ITEMS = 8;
    public const MAX_FEATURES = 5;

    /** API te ei field gula jay */
    public const DATA_FIELDS = ['icon', 'title', 'text', 'features'];

    protected $fillable = ['icon', 'title', 'text', 'features', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /** Eki naam (boro/choto haat alada holeo) ar ache kina - form e "Stay Type" hisebe jay */
    public static function titleTaken(string $title, ?int $ignoreId = null): bool
    {
        return static::whereRaw('LOWER(title) = ?', [mb_strtolower($title)])
            ->when($ignoreId, function ($q) use ($ignoreId) {
                $q->whereKeyNot($ignoreId);
            })
            ->exists();
    }
}
