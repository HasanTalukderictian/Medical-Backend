<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateMedicalVisaSettingsRequest;
use App\Http\Resources\MedicalVisaItemResource;
use App\Http\Resources\MedicalVisaSettingResource;
use App\Models\MedicalVisaSetting;
use App\Models\VisaCountry;
use App\Models\VisaService;
use App\Models\VisaStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

/**
 * ADMIN > NON MEDICAL SERVICES > MEDICAL VISA
 * GET /api/admin/medical-visa            -> lekha + shob country/card/step (off gula o) + limits
 * PUT /api/admin/medical-visa/settings   -> lekha + list + hero picture
 */
class MedicalVisaController extends Controller
{
    public function index(): JsonResponse
    {
        $lists = MedicalVisaSetting::LISTS;

        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new MedicalVisaSettingResource(MedicalVisaSetting::current()),
                'countries' => MedicalVisaItemResource::collection(VisaCountry::ordered()->get()),
                'services' => MedicalVisaItemResource::collection(VisaService::ordered()->get()),
                'steps' => MedicalVisaItemResource::collection(VisaStep::ordered()->get()),
                'limits' => [
                    'countries' => VisaCountry::MAX_ITEMS,
                    'services' => VisaService::MAX_ITEMS,
                    'steps' => VisaStep::MAX_ITEMS,
                    'docs' => ['max' => VisaCountry::DOCS_MAX, 'length' => VisaCountry::DOC_LENGTH],
                    'hero_points' => ['max' => $lists['hero_points'][0], 'length' => $lists['hero_points'][1]],
                    'doc_lists' => ['max' => $lists['personal_docs'][0], 'length' => $lists['personal_docs'][1]],
                    'image_kb' => MedicalVisaSetting::IMAGE_MAX_KB,
                    'icons' => VisaService::ICONS,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateMedicalVisaSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $setting = MedicalVisaSetting::current();

        $values = [];
        foreach (array_keys(MedicalVisaSetting::TEXT) as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }
        foreach (array_keys(MedicalVisaSetting::LISTS) as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = array_values($data[$key]);
            }
        }

        // Notun picture: ager ta muche notun ta rakhi. remove_hero_image=1: website er nijer picture.
        $disk = Storage::disk('public');
        if ($request->hasFile('hero_image')) {
            $old = $setting->hero_image;
            $values['hero_image'] = $request->file('hero_image')->store(MedicalVisaSetting::IMAGE_DIR, 'public');
            if ($old) {
                $disk->delete($old);
            }
        } elseif ($request->boolean('remove_hero_image') && $setting->hero_image) {
            $disk->delete($setting->hero_image);
            $values['hero_image'] = null;
        }

        $values['updated_by'] = $request->user()->id;
        $setting->fill($values)->save();

        return response()->json([
            'status' => true,
            'message' => 'Medical Visa page saved successfully',
            'data' => new MedicalVisaSettingResource($setting->fresh()),
        ]);
    }
}
