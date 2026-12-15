<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContactSettingsRequest;
use App\Http\Resources\ContactPerkResource;
use App\Http\Resources\ContactSettingResource;
use App\Models\ContactMessage;
use App\Models\ContactPerk;
use App\Models\ContactSetting;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > CONTACT PAGE
 * GET /api/admin/contact-page            -> lekha + shob perk card (off gula o) + notun message koyta + limits
 * PUT /api/admin/contact-page/settings   -> page er lekha
 */
class ContactController extends Controller
{
    public function index(): JsonResponse
    {
        $lists = [];
        foreach (ContactSetting::LISTS as $key => $limit) {
            $lists[$key] = ['max' => $limit[0], 'length' => $limit[1]];
        }

        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new ContactSettingResource(ContactSetting::current()),
                'perks' => ContactPerkResource::collection(ContactPerk::ordered()->get()),
                'new_messages' => ContactMessage::where('status', 'new')->count(),
                'limits' => [
                    'lists' => $lists,
                    'perks' => ['max' => ContactPerk::MAX_ITEMS, 'title' => ContactPerk::TITLE_MAX, 'text' => ContactPerk::TEXT_MAX],
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateContactSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $setting = ContactSetting::current();

        $values = [];
        foreach (ContactSetting::FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }
        foreach (array_keys(ContactSetting::LISTS) as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = array_values($data[$key]);
            }
        }
        $values['updated_by'] = $request->user()->id;

        $setting->fill($values)->save();

        return response()->json([
            'status' => true,
            'message' => 'Contact page saved successfully',
            'data' => new ContactSettingResource($setting->fresh()),
        ]);
    }
}
