<?php

namespace App\Models;

use App\Models\Concerns\AirListItem;
use Illuminate\Database\Eloquent\Model;

/** "Why Choose Us" er box */
class AirAmbulanceBenefit extends Model
{
    use AirListItem;

    public const MAX_ITEMS = 9;

    /** API te ei field gula jay */
    public const DATA_FIELDS = ['icon', 'title', 'text'];

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
