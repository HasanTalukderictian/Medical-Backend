<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCareerApplicationRequest;
use App\Http\Resources\CareerJobResource;
use App\Http\Resources\CareerSettingResource;
use App\Models\CareerApplication;
use App\Models\CareerJob;
use App\Models\CareerSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * WEBSITE (public, login lage na)
 * GET  /api/career                -> page er lekha + open job gula (on + deadline par hoy nai)
 * GET  /api/career/jobs/{id}      -> ekta job (bondho/off hole 404)
 * POST /api/career/applications   -> Apply form + CV (minute e 5 bar)
 */
class CareerPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $this->publicData($request);

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function show(Request $request, int $id): JsonResponse
    {
        foreach ($this->publicData($request)['jobs'] as $job) {
            if ((int) $job['id'] === $id) {
                return response()->json(['status' => true, 'data' => $job]);
            }
        }

        return response()->json(['status' => false, 'message' => 'This job is closed or does not exist.'], 404);
    }

    public function storeApplication(StoreCareerApplicationRequest $request): JsonResponse
    {
        $message = 'Application received. Our HR team will contact you.';

        // Lukano "cr_trap" field puron kora = bot. Save kori na, kintu bujhte dei na.
        if (filled($request->input('cr_trap'))) {
            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => ['ref_code' => CareerApplication::newRefCode()],
            ], 201);
        }

        $data = $request->validated();

        // Job dile seta open thakte hobe (khali = general CV)
        $job = null;
        if (! empty($data['job_id'])) {
            $job = CareerJob::find($data['job_id']);
            if (! $job || ! $job->isOpen()) {
                return response()->json([
                    'status' => false,
                    'message' => 'This job is no longer open.',
                    'errors' => ['job_id' => ['This job is no longer open. Please check other positions.']],
                ], 422);
            }
        }

        $file = $request->file('resume');
        $path = $file->store(CareerApplication::CV_DIR, 'local'); // storage/app/career-cvs (website theke khola jay na)

        $experienced = $data['experience'] !== 'entry';
        $ext = strtolower($file->getClientOriginalExtension());
        $base = Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 120, '');

        $item = CareerApplication::create([
            'ref_code' => CareerApplication::newRefCode(),
            'career_job_id' => $job ? $job->id : null,
            'job_title' => $job ? $job->title : null,
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'experience' => $data['experience'],
            'current_company' => $experienced ? ($data['current_company'] ?? null) : null,
            'designation' => $experienced ? ($data['designation'] ?? null) : null,
            'notice_period' => $experienced ? ($data['notice_period'] ?? null) : null,
            'cover_letter' => ($data['cover_letter'] ?? '') !== '' ? $data['cover_letter'] : null,
            'cv_path' => $path,
            'cv_name' => ($base !== '' ? $base : 'cv').'.'.$ext,
            'cv_size' => (int) $file->getSize(),
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => ['ref_code' => $item->ref_code],
        ], 201);
    }

    /** Cache e on thaka shob job thake; deadline protidin bodlay tai filter ekhane */
    private function publicData(Request $request): array
    {
        $data = Cache::rememberForever(CareerSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new CareerSettingResource(CareerSetting::current()))->resolve($request),
                'jobs' => CareerJobResource::collection(CareerJob::active()->ordered()->get())->resolve($request),
            ];
        });

        $today = now()->toDateString();
        $data['jobs'] = array_values(array_filter($data['jobs'], function ($job) use ($today) {
            return empty($job['deadline']) || $job['deadline'] >= $today;
        }));

        return $data;
    }
}
