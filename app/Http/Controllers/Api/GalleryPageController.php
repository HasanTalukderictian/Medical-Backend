<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GalleryCategoryResource;
use App\Http\Resources\GalleryPhotoResource;
use App\Http\Resources\GallerySettingResource;
use App\Models\GalleryCategory;
use App\Models\GalleryPhoto;
use App\Models\GallerySetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/gallery -> lekha + category + photo
 *   - photo: shudhu "show" kora, ar tar category o "show" kora
 *   - category: shudhu "show" kora, ar je gulay komponekhe ekta photo ache
 */
class GalleryPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(GallerySetting::CACHE_KEY, function () use ($request) {
            $photos = GalleryPhoto::active()
                ->whereHas('category', function ($q) {
                    $q->where('is_active', true);
                })
                ->with('category')
                ->ordered()
                ->get();

            $usedIds = $photos->pluck('gallery_category_id')->unique()->all();
            $categories = GalleryCategory::active()->whereIn('id', $usedIds)->ordered()->get();

            return [
                'settings' => (new GallerySettingResource(GallerySetting::current()))->resolve($request),
                'categories' => GalleryCategoryResource::collection($categories)->resolve($request),
                'photos' => GalleryPhotoResource::collection($photos)->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
