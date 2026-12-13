<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ConsultationItemRequest;
use App\Http\Requests\Admin\ReorderConsultationRequest;
use App\Http\Resources\ConsultationItemResource;
use App\Models\ConsultationFaq;
use App\Models\ConsultationHighlight;
use App\Models\ConsultationOffer;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > MEDICAL CONSULTATION > LIST (highlights | offers | faqs)
 * POST   /api/admin/medical-consultation/{list}
 * PUT    /api/admin/medical-consultation/{list}/{id}
 * DELETE /api/admin/medical-consultation/{list}/{id}
 * POST   /api/admin/medical-consultation/{list}/reorder   ids[]
 */
class ConsultationItemController extends Controller
{
    public const LISTS = [
        'highlights' => ConsultationHighlight::class,
        'offers' => ConsultationOffer::class,
        'faqs' => ConsultationFaq::class,
    ];

    private const NAMES = [
        'highlights' => ['one' => 'highlight', 'many' => 'highlights'],
        'offers' => ['one' => 'service card', 'many' => 'service cards'],
        'faqs' => ['one' => 'question', 'many' => 'questions'],
    ];

    public function store(ConsultationItemRequest $request, string $list): JsonResponse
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
            'data' => new ConsultationItemResource($item->fresh()),
        ], 201);
    }

    public function update(ConsultationItemRequest $request, string $list, int $id): JsonResponse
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
            'data' => new ConsultationItemResource($item->fresh()),
        ]);
    }

    public function destroy(string $list, int $id): JsonResponse
    {
        $model = self::LISTS[$list];
        $model::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderConsultationRequest $request, string $list): JsonResponse
    {
        $model = self::LISTS[$list];
        if (! $model::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every '.self::NAMES[$list]['one'].' to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => ConsultationItemResource::collection($model::ordered()->get()),
        ]);
    }

    /** Validated data theke shudhu model er field (khali lekha = null) */
    private function values(ConsultationItemRequest $request, string $model): array
    {
        $data = $request->validated();
        $values = [];
        foreach ($model::DATA_FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $v = $data[$key];
                $values[$key] = $v === '' ? null : $v;
            }
        }

        return $values;
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
