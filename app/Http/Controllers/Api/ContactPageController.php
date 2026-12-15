<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Http\Resources\ContactPerkResource;
use App\Http\Resources\ContactSettingResource;
use App\Models\ContactMessage;
use App\Models\ContactPerk;
use App\Models\ContactSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET  /api/contact            -> lekha + contact info + perk card (shudhu "show" kora gula)
 * POST /api/contact/messages   -> contact form save (minute e 5 bar)
 */
class ContactPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(ContactSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new ContactSettingResource(ContactSetting::current()))->resolve($request),
                'perks' => ContactPerkResource::collection(ContactPerk::active()->ordered()->get())->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function storeMessage(StoreContactMessageRequest $request): JsonResponse
    {
        $message = 'Message received. Our team will get back to you soon.';

        // Lukano "ct_trap" field puron kora = bot. Save kori na, kintu bujhte dei na.
        if (filled($request->input('ct_trap'))) {
            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => ['ref_code' => ContactMessage::newRefCode()],
            ], 201);
        }

        $data = $request->validated();

        $item = ContactMessage::create([
            'ref_code' => ContactMessage::newRefCode(),
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => ($data['email'] ?? '') !== '' ? $data['email'] : null,
            'subject' => ($data['subject'] ?? '') !== '' ? $data['subject'] : null,
            'message' => $data['message'],
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => ['ref_code' => $item->ref_code],
        ], 201);
    }
}
