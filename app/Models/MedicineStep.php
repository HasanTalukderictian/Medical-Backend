<?php

namespace App\Models;

use App\Models\Concerns\MedicineListItem;
use Illuminate\Database\Eloquent\Model;

/** "How it works" er step */
class MedicineStep extends Model
{
    use MedicineListItem;

    public const MAX_ITEMS = 6;

    /** Lekha er max length */
    public const TITLE_MAX = 50;
    public const TEXT_MAX = 200;

    /** API te ei field gula jay */
    public const DATA_FIELDS = ['icon', 'title', 'text'];

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
