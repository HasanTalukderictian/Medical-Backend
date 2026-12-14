<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MedicineItemRequest;
use App\Http\Requests\Admin\ReorderMedicineRequest;
use App\Http\Resources\MedicineItemResource;
use App\Models\MedicineCategory;
use App\Models\MedicinePillar;
use App\Models\MedicineStep;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > MEDICINE > LIST (pillars | steps | categories)
 * POST   /api/admin/medicine/{list}
 * PUT    /api/admin/medicine/{list}/{id}
 * DELETE /api/admin/medicine/{list}/{id}
 * POST   /api/admin/medicine/{list}/reorder     ids[]
 */
class MedicineItemController extends Controller
{
    public const LISTS = [
        'pillars' => MedicinePillar::class,
        'steps' => MedicineStep::class,
        'categories' => MedicineCategory::class,
    ];

    private const NAMES = [
        'pillars' => ['one' => 'card', 'many' => 'cards'],
        'steps' => ['one' => 'step', 'many' => 'steps'],
        'categories' => ['one' => 'category', 'many' => 'categories'],
    ];

    public function store(MedicineItemRequest $request, string $list): JsonResponse
    {
        $model = self::LISTS[$list];
        if ($model::count() >= $model::MAX_ITEMS) {
            return $this->fail('You can add up to '.$model::MAX_ITEMS.' '.self::NAMES[$list]['many'].'.');
        }

        $values = $this->values($request);
        $values['is_active'] = $request->boolean('is_active', true);
        $values['sort_order'] = $model::nextSortOrder();
        $values['created_by'] = $request->user()->id;
        $values['updated_by'] = $request->user()->id;

        $item = $model::create($values);

        return response()->json([
            'status' => true,
            'message' => ucfirst(self::NAMES[$list]['one']).' added successfully',
            'data' => new MedicineItemResource($item->fresh()),
        ], 201);
    }

    public function update(MedicineItemRequest $request, string $list, int $id): JsonResponse
    {
        $model = self::LISTS[$list];
        $item = $model::findOrFail($id);

        $values = $this->values($request);
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $values['updated_by'] = $request->user()->id;
        $item->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new MedicineItemResource($item->fresh()),
        ]);
    }

    public function destroy(string $list, int $id): JsonResponse
    {
        $model = self::LISTS[$list];
        $model::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderMedicineRequest $request, string $list): JsonResponse
    {
        $model = self::LISTS[$list];
        if (! $model::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every '.self::NAMES[$list]['one'].' to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => MedicineItemResource::collection($model::ordered()->get()),
        ]);
    }

    /** Validated data theke icon/title/text (khali lekha = null) */
    private function values(MedicineItemRequest $request): array
    {
        $data = $request->validated();
        $values = [];
        foreach (['icon', 'title', 'text'] as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }
        if (array_key_exists('icon', $values) && $values['icon'] === null) {
            unset($values['icon']); // khali icon = default thakbe
        }

        return $values;
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
