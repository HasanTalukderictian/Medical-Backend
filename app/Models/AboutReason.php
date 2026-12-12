<?php

namespace App\Models;

use App\Models\Concerns\AboutListItem;
use Illuminate\Database\Eloquent\Model;

class AboutReason extends Model
{
    use AboutListItem;

    public const MAX_ITEMS = 8;

    /** Website er About.jsx e je icon gula ache */
    public const ICONS = ['shield', 'wallet', 'route', 'heart', 'globe', 'clock', 'users', 'star'];

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
