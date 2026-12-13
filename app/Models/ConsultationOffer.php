<?php

namespace App\Models;

use App\Models\Concerns\ConsultationListItem;
use Illuminate\Database\Eloquent\Model;

class ConsultationOffer extends Model
{
    use ConsultationListItem;

    public const MAX_ITEMS = 12;

    /** API te ei field gula jay */
    public const DATA_FIELDS = ['icon', 'title', 'text'];

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
