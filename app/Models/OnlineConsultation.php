<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class OnlineConsultation extends Model
{
    /** Website er public data er cache key */
    public const CACHE_KEY = 'online_consultation.public';

    /** Chobi kon disk e thake (config/filesystems.php) */
    public const DISK = 'public';

    /** Folder (storage/app/public/online-consultation) */
    public const DIR = 'online-consultation';

    /** Chobir limit (frontend o eta pay /api/admin/online-consultation er "limits" e) */
    public const MAX_IMAGE_KB = 2048;
    public const MIN_IMAGE_WIDTH = 500;
    public const MIN_IMAGE_HEIGHT = 350;

    protected $fillable = [
        'heading', 'eyebrow', 'title', 'description',
        'button_label', 'button_link', 'image_path', 'image_alt',
        'is_active', 'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** Data bodlale website er cache muche dey */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** Default lekha (website er OnlineService.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'heading' => 'Online Consultation',
            'eyebrow' => 'Online Consultation',
            'title' => 'Not Sure About Your Diagnosis or Treatment Plan?',
            'description' => 'Get a written review, video consultation, or multidisciplinary second opinion from world class Chinese specialists.',
            'button_label' => 'Book Online Consultation',
            'button_link' => '/services/tele-consultation',
            'image_alt' => 'Doctor giving an online video consultation',
            'is_active' => true,
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }

    /**
     * Website e dekhanor puro URL.
     * asset() je host theke request ashche shetai use kore, tai APP_URL bhul thakleo chobi bhange na.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/'.ltrim($this->image_path, '/')) : null;
    }

    public function deleteImageFile(?string $path = null): void
    {
        $path = $path ?? $this->image_path;
        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
