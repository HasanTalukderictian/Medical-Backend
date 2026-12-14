<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AirItemRequest;
use App\Http\Requests\Admin\ReorderAirRequest;
use App\Http\Resources\AirItemResource;
use App\Models\AirAmbulanceBenefit;
use App\Models\AirAmbulanceService;
use App\Models\AirAmbulanceStep;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > AIR AMBULANCE > LIST (services | benefits | steps)
 * POST   /api/admin/air-ambulance/{list}
 * PUT    /api/admin/air-ambulance/{list}/{id}
 * DELETE /api/admin/air-ambulance/{list}/{id}
 * POST   /api/admin/air-ambulance/{list}/reorder     ids[]
 */
class AirItemController extends Controller
{
    public const LISTS = [
        'services' => AirAmbulanceService::class,
        'benefits' => AirAmbulanceBenefit::class,
        'steps' => AirAmbulanceStep::class,
    ];

    private const NAMES = [
        'services' => ['one' => 'service', 'many' => 'services'],
        'benefits' => ['one' => 'box', 'many' => 'boxes'],
        'steps' => ['one' => 'step', 'many' => 'steps'],
    ];

    public function store(AirItemRequest $request, string $list): JsonResponse
    {
        $model = self::LISTS[$list];
        if ($model::count() >= $model::MAX_ITEMS) {
            return $this->fail('You can add up to '.$model::MAX_ITEMS.' '.self::NAMES[$list]['many'].'.');
        }

        $values = $this->values($request, $model);
        $values['is_active'] = $request->boolean('is_active', true);
        $values['sort_order'] = $model::nextSortOrder();
        $values['created_by'] = $request->user()->id;
        $values['updated_by'] = $request->user()->id;

        $item = $model::create($values);

        return response()->json([
            'status' => true,
            'message' => ucfirst(self::NAMES[$list]['one']).' added successfully',
            'data' => new AirItemResource($item->fresh()),
        ], 201);
    }

    public function update(AirItemRequest $request, string $list, int $id): JsonResponse
    {
        $model = self::LISTS[$list];
        $item = $model::findOrFail($id);

        $values = $this->values($request, $model);
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $values['updated_by'] = $request->user()->id;
        $item->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new AirItemResource($item->fresh()),
        ]);
    }

    public function destroy(string $list, int $id): JsonResponse
    {
        $model = self::LISTS[$list];
        $model::findOrFail($id)->delete(); // service muchle purono request e service er naam thake

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderAirRequest $request, string $list): JsonResponse
    {
        $model = self::LISTS[$list];
        if (! $model::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every '.self::NAMES[$list]['one'].' to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => AirItemResource::collection($model::ordered()->get()),
        ]);
    }

    /** Validated data theke shudhu model er field (khali lekha = null) */
    private function values(AirItemRequest $request, string $model): array
    {
        $data = $request->validated();
        $values = [];
        foreach ($model::DATA_FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $v = $data[$key];
                if ($key === 'features') {
                    $values[$key] = array_values($v);
                } else {
                    $values[$key] = $v === '' ? null : $v;
                }
            }
        }

        return $values;
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
