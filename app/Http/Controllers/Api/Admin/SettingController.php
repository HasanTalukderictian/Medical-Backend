<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingUpdateRequest;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

/**
 * ADMIN > SETTINGS
 * GET /api/admin/settings
 * PUT /api/admin/settings   text gula + toggle (1/0) + logo/favicon file + remove_logo/remove_favicon
 */
class SettingController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['status' => true, 'data' => SiteSetting::forApi()]);
    }

    public function update(SettingUpdateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $current = SiteSetting::values();
        $values = [];

        foreach (SiteSetting::TEXT_KEYS as $k) {
            if (array_key_exists($k, $data)) {
                $values[$k] = ($data[$k] ?? '') !== '' ? $data[$k] : null;
            }
        }
        foreach (SiteSetting::TOGGLE_KEYS as $k) {
            if ($request->exists($k)) {
                $values[$k] = $request->boolean($k) ? '1' : '0';
            }
        }

        $deleteLater = [];
        foreach (SiteSetting::IMAGE_KEYS as $k) {
            $old = $current[$k] ?? null;
            if ($request->hasFile($k)) {
                $values[$k] = $request->file($k)->store(SiteSetting::IMAGE_DIR, 'public');
                if ($old) {
                    $deleteLater[] = $old;
                }
            } elseif ($request->boolean('remove_'.$k)) {
                $values[$k] = null;
                if ($old) {
                    $deleteLater[] = $old;
                }
            }
        }

        SiteSetting::put($values);
        foreach ($deleteLater as $path) {
            Storage::disk('public')->delete($path);
        }

        return response()->json([
            'status' => true,
            'message' => 'Settings saved',
            'data' => SiteSetting::forApi(),
        ]);
    }
}
