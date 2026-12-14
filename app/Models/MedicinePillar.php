<?php

namespace App\Models;

use App\Models\Concerns\MedicineListItem;
use Illuminate\Database\Eloquent\Model;

/** "Why trust us" er card */
class MedicinePillar extends Model
{
    use MedicineListItem;

    public const MAX_ITEMS = 6;

    /** Lekha er max length */
    public const TITLE_MAX = 80;
    public const TEXT_MAX = 250;

    /** API te ei field gula jay */
    public const DATA_FIELDS = ['icon', 'title', 'text'];

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
