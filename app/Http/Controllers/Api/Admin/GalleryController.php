<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateGallerySettingsRequest;
use App\Http\Resources\GalleryCategoryResource;
use App\Http\Resources\GalleryPhotoResource;
use App\Http\Resources\GallerySettingResource;
use App\Models\GalleryCategory;
use App\Models\GalleryPhoto;
use App\Models\GallerySetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > MEDIA > GALLERY
 * GET /api/admin/gallery            -> lekha + shob category (photo shonkha shoho) + shob photo (off gula o) + limits
 * PUT /api/admin/gallery/settings   -> page er lekha save
 */
class GalleryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new GallerySettingResource(GallerySetting::current()),
                'categories' => GalleryCategoryResource::collection(self::categoriesWithCounts()),
                'photos' => GalleryPhotoResource::collection(GalleryPhoto::with('category')->ordered()->get()),
                'limits' => [
                    'max_categories' => GalleryCategory::MAX_ITEMS,
                    'max_photos' => GalleryPhoto::MAX_ITEMS,
                    'max_batch' => GalleryPhoto::MAX_BATCH,
                    'image_max_kb' => GalleryPhoto::IMAGE_MAX_KB,
                    'image_min_width' => GalleryPhoto::IMAGE_MIN_WIDTH,
                    'image_min_height' => GalleryPhoto::IMAGE_MIN_HEIGHT,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateGallerySettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = GallerySetting::query()->lockForUpdate()->first() ?? new GallerySetting(GallerySetting::defaults());

            $values = [];
            foreach (GallerySetting::FIELDS as $key) {
                if (array_key_exists($key, $data)) {
                    $v = $data[$key];
                    $values[$key] = $v === '' ? null : $v;
                }
            }
            $values['updated_by'] = $request->user()->id;
            $setting->fill($values)->save();

            return $setting;
        });

        return response()->json([
            'status' => true,
            'message' => 'Gallery page saved successfully',
            'data' => new GallerySettingResource($setting->fresh()),
        ]);
    }

    /** Category + koyta photo (shob / show kora) */
    public static function categoriesWithCounts()
    {
        return GalleryCategory::withCount([
            'photos',
            'photos as active_photos_count' => function ($q) {
                $q->where('is_active', true);
            },
        ])->ordered()->get();
    }
}
