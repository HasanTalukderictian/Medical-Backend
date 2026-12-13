<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AccommodationItemRequest;
use App\Http\Requests\Admin\ReorderAccommodationRequest;
use App\Http\Resources\AccommodationItemResource;
use App\Models\AccommodationFaq;
use App\Models\AccommodationFeature;
use App\Models\AccommodationStay;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > MEDICAL ACCOMMODATION > LIST (stays | features | faqs)
 * POST   /api/admin/medical-accommodation/{list}
 * PUT    /api/admin/medical-accommodation/{list}/{id}
 * DELETE /api/admin/medical-accommodation/{list}/{id}
 * POST   /api/admin/medical-accommodation/{list}/reorder   ids[]
 */
class AccommodationItemController extends Controller
{
    public const LISTS = [
        'stays' => AccommodationStay::class,
        'features' => AccommodationFeature::class,
        'faqs' => AccommodationFaq::class,
    ];

    private const NAMES = [
        'stays' => ['one' => 'stay option', 'many' => 'stay options'],
        'features' => ['one' => 'feature', 'many' => 'features'],
        'faqs' => ['one' => 'question', 'many' => 'questions'],
    ];

    public function store(AccommodationItemRequest $request, string $list): JsonResponse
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
        if ($list === 'stays' && ! array_key_exists('features', $values)) {
            $values['features'] = [];
        }

        $item = $model::create($values);

        return response()->json([
            'status' => true,
            'message' => ucfirst(self::NAMES[$list]['one']).' added successfully',
            'data' => new AccommodationItemResource($item->fresh()),
        ], 201);
    }

    public function update(AccommodationItemRequest $request, string $list, int $id): JsonResponse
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
            'data' => new AccommodationItemResource($item->fresh()),
        ]);
    }

    public function destroy(string $list, int $id): JsonResponse
    {
        $model = self::LISTS[$list];
        $model::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderAccommodationRequest $request, string $list): JsonResponse
    {
        $model = self::LISTS[$list];
        if (! $model::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every '.self::NAMES[$list]['one'].' to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => AccommodationItemResource::collection($model::ordered()->get()),
        ]);
    }

    /** Validated data theke shudhu model er field (khali lekha = null) */
    private function values(AccommodationItemRequest $request, string $model): array
    {
        $data = $request->validated();
        $values = [];
        foreach ($model::DATA_FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $v = $data[$key];
                $values[$key] = is_array($v) ? array_values($v) : ($v === '' ? null : $v);
            }
        }

        return $values;
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
