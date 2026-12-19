<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;

/**
 * WEBSITE: GET /api/settings (login lage na)
 * Header, footer, contact page er naam / phone / social link.
 * Notification er email/toggle ekhane ashe na.
 */
class SettingPageController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['status' => true, 'data' => SiteSetting::forApi(true)]);
    }
}
