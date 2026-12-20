<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PickDropPage;
use Illuminate\Http\JsonResponse;

/**
 * WEBSITE > PICK & DROP
 * GET /api/pick-drop   page er lekha (login lage na)
 */
class PickDropPageController extends Controller
{
    public function index(): JsonResponse
    {
        $page = PickDropPage::current();

        return response()->json([
            'status' => true,
            'data' => [
                'content' => $page->merged(),
                'hero_image_url' => $page->heroImageUrl(),
            ],
        ]);
    }
}
