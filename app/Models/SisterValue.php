<?php

namespace App\Models;

use App\Models\Concerns\SisterListItem;
use Illuminate\Database\Eloquent\Model;

class SisterValue extends Model
{
    use SisterListItem;

    public const MAX_ITEMS = 8;

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
