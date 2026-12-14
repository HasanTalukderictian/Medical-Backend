<?php

namespace App\Models;

use App\Models\Concerns\TeleListItem;
use Illuminate\Database\Eloquent\Model;

class TeleNotice extends Model
{
    use TeleListItem;

    public const MAX_ITEMS = 6;

    /** API te ei field gula jay */
    public const DATA_FIELDS = ['title', 'text'];

    protected $fillable = ['title', 'text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
