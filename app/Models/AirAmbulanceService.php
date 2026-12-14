<?php

namespace App\Models;

use App\Models\Concerns\AirListItem;
use Illuminate\Database\Eloquent\Model;

class AirAmbulanceService extends Model
{
    use AirListItem;

    public const MAX_ITEMS = 8;

    /** Ekta service e koyta choto point */
    public const MAX_FEATURES = 5;

    /** API te ei field gula jay */
    public const DATA_FIELDS = ['icon', 'title', 'text', 'features'];

    protected $fillable = ['icon', 'title', 'text', 'features', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
