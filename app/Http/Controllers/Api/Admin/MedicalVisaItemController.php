<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MedicalVisaItemRequest;
use App\Http\Requests\Admin\ReorderMedicalVisaRequest;
use App\Http\Resources\MedicalVisaItemResource;
use App\Models\MedicalVisaSetting;
use App\Models\VisaCountry;
use App\Models\VisaService;
use App\Models\VisaStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > MEDICAL VISA > country / card / step (ek controller e tin ta list)
 * POST   /api/admin/medical-visa/{type}
 * PUT    /api/admin/medical-visa/{type}/{id}
 * DELETE /api/admin/medical-visa/{type}/{id}
 * POST   /api/admin/medical-visa/{type}/reorder   ids[]
 * {type} = countries | services | steps
 */
class MedicalVisaItemController extends Controller
{
    public const TYPES = [
        'countries' => VisaCountry::class,
        'services' => VisaService::class,
        'steps' => VisaStep::class,
    ];

    /** Message e dekhanor naam */
    private const NAMES = [
        'countries' => ['country', 'countries'],
        'services' => ['card', 'cards'],
        'steps' => ['step', 'steps'],
    ];

    public function store(MedicalVisaItemRequest $request, string $type): JsonResponse
    {
        $model = self::TYPES[$type];
        if ($model::count() >= $model::MAX_ITEMS) {
            return response()->json([
                'status' => false,
                'message' => 'You can add up to '.$model::MAX_ITEMS.' '.self::NAMES[$type][1].'. Delete one first.',
            ], 422);
        }

        $values = $this->values($request, $model);
        $values['is_active'] = $request->boolean('is_active', true);
        $values['sort_order'] = (int) $model::max('sort_order') + 1;

        $item = $model::create($values);

        return response()->json([
            'status' => true,
            'message' => ucfirst(self::NAMES[$type][0]).' added successfully',
            'data' => new MedicalVisaItemResource($item->fresh()),
        ], 201);
    }

    public function update(MedicalVisaItemRequest $request, string $type, int $id): JsonResponse
    {
        $item = self::TYPES[$type]::findOrFail($id);

        $values = $this->values($request, self::TYPES[$type]);
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $item->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new MedicalVisaItemResource($item->fresh()),
        ]);
    }

    public function destroy(string $type, int $id): JsonResponse
    {
        self::TYPES[$type]::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderMedicalVisaRequest $request, string $type): JsonResponse
    {
        $model = self::TYPES[$type];
        $ids = array_map('intval', $request->input('ids'));

        // Shob id thakte hobe (kom / beshi / onno list er id hole 422)
        $all = $model::pluck('id')->map(function ($id) {
            return (int) $id;
        })->all();
        $check = $ids;
        sort($check);
        sort($all);
        if ($check !== $all) {
            return response()->json([
                'status' => false,
                'message' => 'Send the id of every '.self::NAMES[$type][0].' to change the order.',
            ], 422);
        }

        DB::transaction(function () use ($model, $ids) {
            foreach ($ids as $i => $id) {
                $model::whereKey($id)->update(['sort_order' => $i + 1]);
            }
        });
        Cache::forget(MedicalVisaSetting::CACHE_KEY);

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => MedicalVisaItemResource::collection($model::ordered()->get()),
        ]);
    }

    /** Validated data theke shudhu oi model er field (khali lekha = null) */
    private function values(MedicalVisaItemRequest $request, string $model): array
    {
        $data = $request->validated();
        $values = [];
        foreach ($model::FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }
        if (array_key_exists('docs', $values)) {
            $values['docs'] = array_values($values['docs']);
        }

        return $values;
    }
}
