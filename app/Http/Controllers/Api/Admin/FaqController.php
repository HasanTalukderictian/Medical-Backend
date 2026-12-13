<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateFaqSettingsRequest;
use App\Http\Resources\FaqCategoryResource;
use App\Http\Resources\FaqResource;
use App\Http\Resources\FaqSettingResource;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FaqSetting;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > HOME PAGE > FAQ
 * GET /api/admin/faq            -> lekha + shob category (proshno shonkha soho) + shob proshno + limits
 * PUT /api/admin/faq/settings   -> page er lekha
 */
class FaqController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new FaqSettingResource(FaqSetting::current()),
                'categories' => FaqCategoryResource::collection(FaqCategory::withCount('faqs')->ordered()->get()),
                'faqs' => FaqResource::collection(Faq::ordered()->get()),
                'limits' => [
                    'max_categories' => FaqCategory::MAX_ITEMS,
                    'max_faqs' => Faq::MAX_ITEMS,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateFaqSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $setting = FaqSetting::current();

        $values = [];
        foreach (FaqSetting::FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $v = $data[$key];
                $values[$key] = $v === '' ? null : $v;
            }
        }
        $values['updated_by'] = $request->user()->id;
        $setting->fill($values)->save();

        return response()->json([
            'status' => true,
            'message' => 'FAQ page saved successfully',
            'data' => new FaqSettingResource($setting->fresh()),
        ]);
    }
}
