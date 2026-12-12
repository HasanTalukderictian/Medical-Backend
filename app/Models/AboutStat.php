<?php

namespace App\Models;

use App\Models\Concerns\AboutListItem;
use Illuminate\Database\Eloquent\Model;

class AboutStat extends Model
{
    use AboutListItem;

    public const MAX_ITEMS = 6;
    public const MAX_VALUE = 99999999;

    protected $fillable = ['value', 'suffix', 'label', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'value' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
