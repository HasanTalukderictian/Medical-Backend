<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCareerApplicationRequest;
use App\Http\Resources\CareerApplicationResource;
use App\Models\CareerApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ADMIN > CAREER > APPLICATIONS (website er Apply form theke)
 * GET    /api/admin/career/applications?status=new&q=rahim&job=3&page=1   (job=general -> shudhu general CV)
 * GET    /api/admin/career/applications/export?status=&q=&job=          (Excel er jonno shob row)
 * GET    /api/admin/career/applications/{id}/cv                          (CV download, login lage)
 * PUT    /api/admin/career/applications/{id}      status, admin_note
 * DELETE /api/admin/career/applications/{id}      (CV file o muche)
 */
class CareerApplicationController extends Controller
{
    public const EXPORT_LIMIT = 5000;

    public function index(Request $request): JsonResponse
    {
        $page = $this->filtered($request)->paginate(CareerApplication::PER_PAGE)->withQueryString();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => CareerApplicationResource::collection($page->items()),
                'meta' => [
                    'current_page' => $page->currentPage(),
                    'last_page' => $page->lastPage(),
                    'per_page' => $page->perPage(),
                    'total' => $page->total(),
                ],
                'counts' => $this->counts(),
            ],
        ]);
    }

    public function export(Request $request): JsonResponse
    {
        $query = $this->filtered($request);
        $total = (clone $query)->count();
        $items = $query->limit(self::EXPORT_LIMIT)->get();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => CareerApplicationResource::collection($items),
                'total' => $total,
                'limit' => self::EXPORT_LIMIT,
            ],
        ]);
    }

    public function cv(CareerApplication $careerApplication)
    {
        $disk = Storage::disk('local');
        if (! $careerApplication->cv_path || ! $disk->exists($careerApplication->cv_path)) {
            return response()->json(['status' => false, 'message' => 'The CV file was not found.'], 404);
        }

        $name = $careerApplication->ref_code.'-'.$careerApplication->cv_name;

        return $disk->download($careerApplication->cv_path, $name, [
            'Access-Control-Expose-Headers' => 'Content-Disposition',
        ]);
    }

    public function update(UpdateCareerApplicationRequest $request, CareerApplication $careerApplication): JsonResponse
    {
        $data = $request->validated();
        $values = ['handled_by' => $request->user()->id];
        if (array_key_exists('status', $data)) {
            $values['status'] = $data['status'];
        }
        if (array_key_exists('admin_note', $data)) {
            $values['admin_note'] = $data['admin_note'] === '' ? null : $data['admin_note'];
        }
        $careerApplication->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Application updated',
            'data' => new CareerApplicationResource($careerApplication->fresh('handler')),
            'counts' => $this->counts(),
        ]);
    }

    public function destroy(CareerApplication $careerApplication): JsonResponse
    {
        $careerApplication->delete(); // model CV file o muche dey

        return response()->json([
            'status' => true,
            'message' => 'Application deleted',
            'counts' => $this->counts(),
        ]);
    }

    /** ?status=new&q=rahim&job=3 -> query (notun gula age) */
    private function filtered(Request $request)
    {
        $status = (string) $request->query('status', 'all');
        $q = trim((string) $request->query('q', ''));
        $job = (string) $request->query('job', '');

        $query = CareerApplication::with('handler:id,name')->latest('id');
        if (in_array($status, CareerApplication::STATUSES, true)) {
            $query->where('status', $status);
        }
        if ($job === 'general') {
            $query->whereNull('job_title');
        } elseif (ctype_digit($job)) {
            $query->where('career_job_id', (int) $job);
        }
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';
            $query->where(function ($w) use ($like) {
                $w->where('full_name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('ref_code', 'like', $like)
                    ->orWhere('job_title', 'like', $like)
                    ->orWhere('current_company', 'like', $like)
                    ->orWhere('designation', 'like', $like);
            });
        }

        return $query;
    }

    /** { all, new, shortlisted, interview, hired, rejected } */
    private function counts(): array
    {
        $rows = CareerApplication::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $out = ['all' => 0];
        foreach (CareerApplication::STATUSES as $s) {
            $out[$s] = (int) ($rows[$s] ?? 0);
            $out['all'] += $out[$s];
        }

        return $out;
    }
}
