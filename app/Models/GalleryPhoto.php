<?php

namespace App\Models;

use App\Models\Concerns\GalleryListItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class GalleryPhoto extends Model
{
    use GalleryListItem;

    public const MAX_ITEMS = 300;

    public const IMAGE_MAX_KB = 4096;     // 4 MB
    public const IMAGE_MIN_WIDTH = 600;   // px
    public const IMAGE_MIN_HEIGHT = 400;  // px

    /** Ek bar e koyta photo-r kaj (show/hide/move/delete) kora jabe */
    public const MAX_BATCH = 100;

    protected $fillable = [
        'gallery_category_id', 'title', 'image_path', 'width', 'height',
        'sort_order', 'is_active', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'gallery_category_id' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    /** Notun photo list er shobar age boshe */
    public static function firstSortOrder(): int
    {
        $min = static::min('sort_order');

        return $min === null ? 1 : (int) $min - 1;
    }

    /** Chobi save kore: [path, width, height] */
    public static function storeImage(UploadedFile $file): array
    {
        $size = @getimagesize($file->getRealPath());
        $path = $file->store(GallerySetting::DIR, GallerySetting::DISK);

        return [$path, $size ? (int) $size[0] : null, $size ? (int) $size[1] : null];
    }

    /** "hospital_front-view.jpg" -> "Hospital front view" (title na dile) */
    public static function titleFromFile(UploadedFile $file): string
    {
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $name = trim(preg_replace('/[\s_.\-]+/u', ' ', (string) $name));
        if ($name === '') {
            return 'Photo';
        }

        return Str::limit(Str::ucfirst($name), 100, '');
    }
}
