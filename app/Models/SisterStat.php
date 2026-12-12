<?php

namespace App\Models;

use App\Models\Concerns\SisterListItem;
use Illuminate\Database\Eloquent\Model;

class SisterStat extends Model
{
    use SisterListItem;

    public const MAX_ITEMS = 6;
    public const MAX_VALUE = 99999999;

    protected $fillable = ['value', 'suffix', 'label', 'auto_count', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'value' => 'integer',
        'auto_count' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
