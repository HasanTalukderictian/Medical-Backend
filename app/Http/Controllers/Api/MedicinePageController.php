<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicineRequestRequest;
use App\Http\Resources\MedicineItemResource;
use App\Http\Resources\MedicineSettingResource;
use App\Models\MedicineCategory;
use App\Models\MedicinePillar;
use App\Models\MedicineRequest;
use App\Models\MedicineSetting;
use App\Models\MedicineStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * WEBSITE (public, login lage na)
 * GET  /api/medicine            -> lekha + pillar + step + category (shudhu "show" kora gula)
 * POST /api/medicine/requests   -> request form + prescription save (minute e 5 bar)
 */
class MedicinePageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(MedicineSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new MedicineSettingResource(MedicineSetting::current()))->resolve($request),
                'pillars' => MedicineItemResource::collection(MedicinePillar::active()->ordered()->get())->resolve($request),
                'steps' => MedicineItemResource::collection(MedicineStep::active()->ordered()->get())->resolve($request),
                'categories' => MedicineItemResource::collection(MedicineCategory::active()->ordered()->get())->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function storeRequest(StoreMedicineRequestRequest $request): JsonResponse
    {
        $message = 'Request received. Our pharmacist will send you a quote within 24 hours.';

        // Lukano "md_trap" field puron kora = bot. Save kori na, kintu bujhte dei na.
        if (filled($request->input('md_trap'))) {
            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => ['ref_code' => MedicineRequest::newRefCode()],
            ], 201);
        }

        $data = $request->validated();

        // Prescription private disk e (storage/app/medicine-prescriptions), website theke dekha jay na
        $files = [];
        try {
            foreach ($request->file('prescriptions', []) as $file) {
                $files[] = [
                    'path' => $file->store(MedicineRequest::DIR, MedicineRequest::DISK),
                    'name' => mb_substr($file->getClientOriginalName(), 0, 150),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }

            $item = MedicineRequest::create([
                'ref_code' => MedicineRequest::newRefCode(),
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => ($data['email'] ?? '') !== '' ? $data['email'] : null,
                'district' => $data['district'],
                'doctor' => ($data['doctor'] ?? '') !== '' ? $data['doctor'] : null,
                'urgency' => $data['urgency'],
                'medicines' => array_values($data['medicines']),
                'prescriptions' => $files,
                'notes' => ($data['notes'] ?? '') !== '' ? $data['notes'] : null,
                'status' => 'new',
                'ip' => $request->ip(),
            ]);
        } catch (\Throwable $e) {
            foreach ($files as $f) {
                Storage::disk(MedicineRequest::DISK)->delete($f['path']);
            }
            throw $e;
        }

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => ['ref_code' => $item->ref_code],
        ], 201);
    }
}
