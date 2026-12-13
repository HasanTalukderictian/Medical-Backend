<?php

namespace App\Models;

use App\Models\Concerns\AccommodationListItem;
use Illuminate\Database\Eloquent\Model;

class AccommodationFeature extends Model
{
    use AccommodationListItem;

    public const MAX_ITEMS = 12;

    public const DATA_FIELDS = ['icon', 'title', 'text'];

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
