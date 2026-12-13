<?php

namespace App\Models;

use App\Models\Concerns\FaqListItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FaqCategory extends Model
{
    use FaqListItem;

    public const MAX_ITEMS = 12;

    /** Website e "All" tab nijei thake, tai ei naam rakha jabe na */
    public const RESERVED = ['all'];

    protected $fillable = ['name', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    /** Eki naam (choto/boro hater lekha alada dhora hoy na) age thekei ache? */
    public static function nameTaken(string $name, ?int $ignoreId = null): bool
    {
        return static::query()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
            ->when($ignoreId, function ($q) use ($ignoreId) {
                $q->whereKeyNot($ignoreId);
            })
            ->exists();
    }
}
