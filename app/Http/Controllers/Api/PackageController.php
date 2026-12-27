<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\JsonResponse;

/**
 * WEBSITE > PACKAGES
 * GET /api/packages   active package list (login lage na)
 */
class PackageController extends Controller
{
    public function index(): JsonResponse
    {
        $items = Package::query()->active()->ordered()->get();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => PackageResource::collection($items)->resolve(request()),
                'categories' => Package::categories(),
            ],
        ]);
    }
}
