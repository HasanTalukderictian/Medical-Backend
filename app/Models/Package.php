<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Treatment package (admin theke manage, website e dekhay) */
class Package extends Model
{
    protected $table = 'packages';

    protected $fillable = [
        'title', 'slug', 'image', 'icon', 'category', 'color',
        'cost_min', 'cost_max', 'sort', 'is_active',
    ];

    protected $casts = [
        'cost_min' => 'integer',
        'cost_max' => 'integer',
        'sort' => 'integer',
        'is_active' => 'boolean',
    ];

    /** Category list (frontend er sathe mil rakhte hobe) */
    public static function categories(): array
    {
        return [
            ['id' => 'heart', 'label' => 'Heart', 'icon' => 'heart'],
            ['id' => 'cancer', 'label' => 'Cancer', 'icon' => 'shield'],
            ['id' => 'ortho', 'label' => 'Bone & Joint', 'icon' => 'bone'],
            ['id' => 'transplant', 'label' => 'Transplant', 'icon' => 'kidney'],
            ['id' => 'neuro', 'label' => 'Neuro & Spine', 'icon' => 'brain'],
            ['id' => 'general', 'label' => 'General', 'icon' => 'stetho'],
        ];
    }

    /** Validation er jonno sudhu id gula */
    public static function categoryValues(): array
    {
        return array_column(self::categories(), 'id');
    }

    public static function categoryLabel(?string $id): string
    {
        foreach (self::categories() as $c) {
            if ($c['id'] === $id) {
                return $c['label'];
            }
        }

        return (string) $id;
    }

    /** title theke unique slug */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'package';
        }
        $slug = $base;
        $i = 2;
        while (self::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return asset('storage/'.$this->image);
    }

    public function deleteImage(): void
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            Storage::disk('public')->delete($this->image);
        }
    }

    public function costText(): string
    {
        if ($this->cost_min === $this->cost_max) {
            return '৳'.$this->cost_min.' Lakh';
        }

        return '৳'.$this->cost_min.' – ৳'.$this->cost_max.' Lakh';
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort')->orderBy('id');
    }
}
