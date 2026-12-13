<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreConsultationLeadRequest;
use App\Http\Resources\ConsultationItemResource;
use App\Http\Resources\ConsultationSettingResource;
use App\Models\ConsultationFaq;
use App\Models\ConsultationHighlight;
use App\Models\ConsultationOffer;
use App\Models\ConsultationRequest;
use App\Models\ConsultationSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET  /api/medical-consultation            -> lekha + highlight + offer + faq (shudhu "show" kora gula)
 * POST /api/medical-consultation/requests   -> "Request Call Back" form save (minute e 5 bar)
 */
class ConsultationPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(ConsultationSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new ConsultationSettingResource(ConsultationSetting::current()))->resolve($request),
                'highlights' => ConsultationItemResource::collection(ConsultationHighlight::active()->ordered()->get())->resolve($request),
                'offers' => ConsultationItemResource::collection(ConsultationOffer::active()->ordered()->get())->resolve($request),
                'faqs' => ConsultationItemResource::collection(ConsultationFaq::active()->ordered()->get())->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function storeRequest(StoreConsultationLeadRequest $request): JsonResponse
    {
        $ok = [
            'status' => true,
            'message' => 'Request received. Our team will call you very soon.',
        ];

        // Lukano "mc_trap" field puron kora = bot. Save kori na, kintu bujhte dei na.
        // ("company" ar check kori na: Chrome oita autofill kore dey)
        if (filled($request->input('mc_trap'))) {
            return response()->json($ok, 201);
        }

        $data = $request->validated();
        $lead = ConsultationRequest::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'specialty' => $data['specialty'],
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        $ok['data'] = ['id' => $lead->id];

        return response()->json($ok, 201);
    }
}
