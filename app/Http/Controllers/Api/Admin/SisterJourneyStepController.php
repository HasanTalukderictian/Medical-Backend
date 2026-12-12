<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderSisterRequest;
use App\Http\Requests\Admin\SisterJourneyStepRequest;
use App\Http\Resources\SisterJourneyStepResource;
use App\Models\SisterJourneyStep;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > COMPANY > SISTER CONCERNS > "HOW WE WORK TOGETHER" steps
 * POST   /api/admin/sister-concerns/journey
 * PUT    /api/admin/sister-concerns/journey/{step}
 * DELETE /api/admin/sister-concerns/journey/{step}
 * POST   /api/admin/sister-concerns/journey/reorder   ids[]
 */
class SisterJourneyStepController extends Controller
{
    private const FIELDS = ['icon', 'title', 'by_text', 'text'];

    public function store(SisterJourneyStepRequest $request): JsonResponse
    {
        if (SisterJourneyStep::count() >= SisterJourneyStep::MAX_ITEMS) {
            return $this->fail('You can add up to '.SisterJourneyStep::MAX_ITEMS.' steps.');
        }

        $values = $this->clean($request->safe()->only(self::FIELDS));
        $values['is_active'] = $request->boolean('is_active', true);
        $values['sort_order'] = SisterJourneyStep::nextSortOrder();
        $values['created_by'] = $request->user()->id;
        $values['updated_by'] = $request->user()->id;

        $item = SisterJourneyStep::create($values);

        return response()->json([
            'status' => true,
            'message' => 'Step added successfully',
            'data' => new SisterJourneyStepResource($item->fresh()),
        ], 201);
    }

    public function update(SisterJourneyStepRequest $request, SisterJourneyStep $step): JsonResponse
    {
        $values = $this->clean($request->safe()->only(self::FIELDS));
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $values['updated_by'] = $request->user()->id;
        $step->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new SisterJourneyStepResource($step->fresh()),
        ]);
    }

    public function destroy(SisterJourneyStep $step): JsonResponse
    {
        $step->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderSisterRequest $request): JsonResponse
    {
        if (! SisterJourneyStep::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every step to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => SisterJourneyStepResource::collection(SisterJourneyStep::ordered()->get()),
        ]);
    }

    /** "by_text" faka hole null */
    private function clean(array $values): array
    {
        if (array_key_exists('by_text', $values) && $values['by_text'] === '') {
            $values['by_text'] = null;
        }

        return $values;
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
