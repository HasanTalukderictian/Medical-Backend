<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePickDropPageRequest;
use App\Models\PickDropPage;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > NON MEDICAL > PICK & DROP > Page content
 * GET /api/admin/pick-drop/page   page er lekha + icon list + limit
 * PUT /api/admin/pick-drop/page   content (JSON) + hero_image (file) + remove_hero_image
 */
class PickDropPageController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json(['status' => true, 'data' => $this->payload(PickDropPage::current())]);
    }

    public function update(UpdatePickDropPageRequest $request): JsonResponse
    {
        $data = $request->validated();
        $page = PickDropPage::current();

        $values = ['content' => $this->clean($data['content'])];

        if ($request->hasFile('hero_image')) {
            $page->deleteHeroImage();
            $values['hero_image'] = $request->file('hero_image')->store('pick-drop', 'public');
        } elseif ($request->boolean('remove_hero_image')) {
            $page->deleteHeroImage();
            $values['hero_image'] = null;
        }

        $page->fill($values)->save();

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => $this->payload($page->fresh()),
        ]);
    }

    /** Shudhu jana key gula rakhi (baire theke onno kichu ashle bad) */
    private function clean(array $c): array
    {
        $def = PickDropPage::defaults();
        $pick = fn (array $src, array $keys) => array_intersect_key($src, array_flip($keys));
        $item = fn (array $keys) => fn ($row) => $pick(is_array($row) ? $row : [], $keys);

        $hero = $pick($c['hero'] ?? [], array_keys($def['hero']));
        $hero['points'] = array_values(array_filter((array) ($hero['points'] ?? []), fn ($p) => $p !== ''));

        $steps = $pick($c['steps'] ?? [], ['label', 'title', 'text']);
        $steps['items'] = array_map($item(['icon', 'title', 'text']), array_values($c['steps']['items'] ?? []));

        $services = $pick($c['services'] ?? [], ['label', 'title', 'text']);
        $services['items'] = array_map($item(['icon', 'title', 'text']), array_values($c['services']['items'] ?? []));

        $cities = array_map(function ($row) use ($item) {
            $r = $item(['city', 'country', 'airport'])($row);
            $r['airport'] = strtoupper((string) ($r['airport'] ?? ''));

            return $r;
        }, array_values($c['cities'] ?? []));

        return [
            'hero' => $hero,
            'contact' => $pick($c['contact'] ?? [], array_keys($def['contact'])),
            'form' => $pick($c['form'] ?? [], array_keys($def['form'])),
            'stats' => array_map($item(['value', 'label', 'icon']), array_values($c['stats'] ?? [])),
            'steps' => $steps,
            'services' => $services,
            'cta' => $pick($c['cta'] ?? [], array_keys($def['cta'])),
            'cities' => $cities,
            'vehicles' => array_map($item(['name']), array_values($c['vehicles'] ?? [])),
        ];
    }

    private function payload(PickDropPage $page): array
    {
        return [
            'content' => $page->merged(),
            'hero_image_url' => $page->heroImageUrl(),
            'icons' => PickDropPage::ICONS,
            'limits' => PickDropPage::LIMITS,
            'updated_at' => $page->updated_at ? $page->updated_at->toIso8601String() : null,
        ];
    }
}
