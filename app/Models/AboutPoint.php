<?php

namespace App\Models;

use App\Models\Concerns\AboutListItem;
use Illuminate\Database\Eloquent\Model;

class AboutPoint extends Model
{
    use AboutListItem;

    public const MAX_ITEMS = 8;

    protected $fillable = ['text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
