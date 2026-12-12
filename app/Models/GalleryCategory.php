<?php

namespace App\Models;

use App\Models\Concerns\GalleryListItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class GalleryCategory extends Model
{
    use GalleryListItem;

    public const MAX_ITEMS = 12;

    /** Website nijei "All" dekhay, tai ei naam dewa jabe na */
    public const RESERVED_NAMES = ['all'];

    protected $fillable = ['name', 'slug', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class);
    }

    public static function nextSortOrder(): int
    {
        return (int) static::max('sort_order') + 1;
    }

    /** "Patient Care" -> "patient-care" (ager thakle -2, -3 ...) */
    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($name), 44, '');
        if ($base === '') {
            $base = 'category';
        }

        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            $q->whereKeyNot($ignoreId);
        })->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    /** Eki naam (boro/choto haat alada holeo) ar ache kina */
    public static function nameTaken(string $name, ?int $ignoreId = null): bool
    {
        return static::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
            ->when($ignoreId, function ($q) use ($ignoreId) {
                $q->whereKeyNot($ignoreId);
            })
            ->exists();
    }
}
