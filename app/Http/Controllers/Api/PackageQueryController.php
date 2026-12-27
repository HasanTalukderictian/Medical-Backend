<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePackageQueryRequest;
use App\Models\PackageQuery;
use Illuminate\Http\JsonResponse;

/**
 * WEBSITE > PACKAGE QUERY (enquiry form)
 * POST /api/package-queries   (throttle:5,1)
 */
class PackageQueryController extends Controller
{
    public function store(StorePackageQueryRequest $request): JsonResponse
    {
        $data = $request->validated();

        $query = PackageQuery::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'package' => ($data['package'] ?? '') !== '' ? $data['package'] : null,
            'budget' => ($data['budget'] ?? '') !== '' ? $data['budget'] : null,
            'message' => ($data['message'] ?? '') !== '' ? $data['message'] : null,
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Query sent successfully',
            'data' => ['ref_code' => $query->ref_code],
        ], 201);
    }
}
