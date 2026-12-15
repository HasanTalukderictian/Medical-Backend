<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CareerJobRequest;
use App\Http\Requests\Admin\ReorderCareerJobsRequest;
use App\Http\Resources\CareerJobResource;
use App\Models\CareerJob;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > CAREER > JOBS
 * POST   /api/admin/career/jobs
 * PUT    /api/admin/career/jobs/{id}
 * DELETE /api/admin/career/jobs/{id}     (application gula thake, "job_title" e naam thake)
 * POST   /api/admin/career/jobs/reorder  ids[]
 */
class CareerJobController extends Controller
{
    public function store(CareerJobRequest $request): JsonResponse
    {
        if (CareerJob::count() >= CareerJob::MAX_ITEMS) {
            return response()->json(['status' => false, 'message' => 'You can add up to '.CareerJob::MAX_ITEMS.' jobs. Delete old ones first.'], 422);
        }

        $values = $this->values($request);
        $values['is_active'] = $request->boolean('is_active', true);
        $values['is_urgent'] = $request->boolean('is_urgent');
        $values['sort_order'] = CareerJob::nextSortOrder();
        $values['created_by'] = $request->user()->id;
        $values['updated_by'] = $request->user()->id;

        $item = CareerJob::create($values);

        return response()->json([
            'status' => true,
            'message' => 'Job added successfully',
            'data' => new CareerJobResource($this->load($item->id)),
        ], 201);
    }

    public function update(CareerJobRequest $request, int $id): JsonResponse
    {
        $item = CareerJob::findOrFail($id);

        $values = $this->values($request);
        foreach (['is_active', 'is_urgent'] as $key) {
            if ($request->has($key)) {
                $values[$key] = $request->boolean($key);
            }
        }
        $values['updated_by'] = $request->user()->id;
        $item->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new CareerJobResource($this->load($item->id)),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        CareerJob::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderCareerJobsRequest $request): JsonResponse
    {
        if (! CareerJob::reorderTo($request->input('ids'))) {
            return response()->json(['status' => false, 'message' => 'Send the id of every job to change the order.'], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => CareerJobResource::collection(CareerJob::withCount('applications')->ordered()->get()),
        ]);
    }

    private function load(int $id): CareerJob
    {
        return CareerJob::withCount('applications')->findOrFail($id);
    }

    /** Validated data (khali lekha = null) */
    private function values(CareerJobRequest $request): array
    {
        $data = $request->validated();
        $values = [];
        foreach (CareerJobRequest::TEXT as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }
        foreach (array_keys(CareerJob::LISTS) as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = array_values($data[$key]);
            }
        }

        return $values;
    }
}
