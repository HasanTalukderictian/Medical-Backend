<?php

namespace App\Models;

use App\Models\Concerns\AccommodationListItem;
use Illuminate\Database\Eloquent\Model;

class AccommodationFaq extends Model
{
    use AccommodationListItem;

    public const MAX_ITEMS = 20;

    public const DATA_FIELDS = ['question', 'answer'];

    protected $fillable = ['question', 'answer', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
