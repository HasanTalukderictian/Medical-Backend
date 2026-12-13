<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqSettingResource;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FaqSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/faq  -> lekha + category (jekhane "show" kora proshno ache) + proshno
 */
class FaqPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(FaqSetting::CACHE_KEY, function () use ($request) {
            $categories = FaqCategory::active()->ordered()->get(['id', 'name']);
            $names = $categories->pluck('name', 'id');

            $faqs = Faq::active()
                ->whereIn('faq_category_id', $categories->pluck('id'))
                ->ordered()
                ->get(['id', 'faq_category_id', 'question', 'answer']);

            // Category gula nijer order e, proshno gula category onujayi shajano
            $used = $faqs->pluck('faq_category_id')->unique()->all();
            $categories = $categories->filter(function ($c) use ($used) {
                return in_array($c->id, $used, true);
            })->values();
            $order = $categories->pluck('id')->flip();
            $faqs = $faqs->sortBy(function ($f) use ($order) {
                return [$order[$f->faq_category_id], $f->sort_order, $f->id];
            })->values();

            return [
                'settings' => (new FaqSettingResource(FaqSetting::current()))->resolve($request),
                'categories' => $categories->map(function ($c) {
                    return ['id' => $c->id, 'name' => $c->name];
                })->all(),
                'faqs' => $faqs->map(function ($f) use ($names) {
                    return [
                        'id' => $f->id,
                        'category' => $names[$f->faq_category_id],
                        'question' => $f->question,
                        'answer' => $f->answer,
                    ];
                })->all(),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
