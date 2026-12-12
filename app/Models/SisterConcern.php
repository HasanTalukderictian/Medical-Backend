<?php

namespace App\Models;

use App\Models\Concerns\SisterListItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SisterConcern extends Model
{
    use SisterListItem;

    public const MAX_ITEMS = 20;
    public const MAX_SERVICES = 6;

    /** Logo: chhoto, Website chobi: boro */
    public const LOGO_MAX_KB = 1024;
    public const LOGO_MIN_SIZE = 64;      // px
    public const IMAGE_MAX_KB = 3072;
    public const IMAGE_MIN_WIDTH = 600;   // px
    public const IMAGE_MIN_HEIGHT = 350;  // px

    /** form field => column */
    public const IMAGES = [
        'logo' => 'logo_path',
        'image' => 'image_path',
    ];

    /** Bahirer website: https://... ; Nijer page: /, /services ... */
    public const EXTERNAL_URL_REGEX = '/^https?:\/\/[^\s\/$.?#][^\s]*$/i';
    public const INTERNAL_URL_REGEX = '/^\/(?!\/)[^\s]*$/';

    public const FIELDS = [
        'name', 'short', 'url', 'is_internal', 'domain', 'category', 'subtitle',
        'color', 'tagline', 'text', 'services',
    ];

    protected $fillable = [
        'slug', 'name', 'short', 'url', 'is_internal', 'domain', 'category', 'subtitle',
        'color', 'logo_path', 'image_path', 'tagline', 'text', 'services',
        'is_group_head', 'sort_order', 'is_active', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'services' => 'array',
        'is_internal' => 'boolean',
        'is_group_head' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /** "Akashbari Holidays" -> "akashbari-holidays" (ager thakle -2, -3 ...) */
    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'company';
        }
        $base = Str::limit($base, 50, '');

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

    /** "Akashbari Holidays" -> "AH" */
    public static function initials(string $name): string
    {
        $words = preg_split('/[\s\-&]+/u', trim($name)) ?: [];
        $out = '';
        foreach ($words as $w) {
            if ($w !== '' && mb_strlen($out) < 2) {
                $out .= mb_strtoupper(mb_substr($w, 0, 1));
            }
        }

        return $out !== '' ? $out : 'CO';
    }

    /** "https://www.example.com/abc" -> "example.com" */
    public static function domainFrom(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        $host = parse_url($url, PHP_URL_HOST);
        if (! $host) {
            return null;
        }

        return Str::limit(preg_replace('/^www\./i', '', strtolower($host)), 80, '');
    }

    /** Ekta-i Group Head thakbe: eke Group Head korle bakider bad dey */
    public function makeGroupHead(): void
    {
        DB::transaction(function () {
            static::whereKeyNot($this->id)->where('is_group_head', true)->update(['is_group_head' => false]);
            $this->forceFill(['is_group_head' => true])->save();
        });
        Cache::forget(SisterSetting::CACHE_KEY);
    }

    public function deleteFiles(): void
    {
        SisterSetting::deleteFile($this->logo_path);
        SisterSetting::deleteFile($this->image_path);
    }
}
