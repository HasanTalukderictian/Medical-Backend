<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePackageRequest;
use App\Http\Requests\Admin\UpdatePackageRequest;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > NON MEDICAL > PACKAGES
 * GET    /api/admin/packages
 * POST   /api/admin/packages            (title, icon, category, color, cost_min, cost_max, is_active, image)
 * POST   /api/admin/packages/reorder    { ids: [3,1,2,...] }
 * PUT    /api/admin/packages/{id}       (FormData -> POST + _method=PUT)
 * DELETE /api/admin/packages/{id}
 */
class PackageController extends Controller
{
    public function index(): JsonResponse
    {
        $items = Package::query()->ordered()->get();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => PackageResource::collection($items)->resolve(request()),
                'categories' => Package::categories(),
            ],
        ]);
    }

    public function store(StorePackageRequest $request): JsonResponse
    {
        $data = $request->validated();

        $package = new Package();
        $package->title = $data['title'];
        $package->slug = Package::uniqueSlug($data['title']);
        $package->icon = $data['icon'];
        $package->category = $data['category'];
        $package->color = $data['color'];
        $package->cost_min = $data['cost_min'];
        $package->cost_max = $data['cost_max'];
        $package->is_active = $data['is_active'] ?? true;
        $package->sort = (int) (Package::max('sort') ?? 0) + 1;

        if ($request->hasFile('image')) {
            $package->image = $request->file('image')->store('packages', 'public');
        }

        $package->save();

        return response()->json([
            'status' => true,
            'message' => 'Package added successfully',
            'data' => ['item' => (new PackageResource($package))->resolve($request)],
        ], 201);
    }

    public function update(UpdatePackageRequest $request, int $id): JsonResponse
    {
        $package = Package::findOrFail($id);
        $data = $request->validated();

        $package->title = $data['title'];
        $package->slug = Package::uniqueSlug($data['title'], $package->id);
        $package->icon = $data['icon'];
        $package->category = $data['category'];
        $package->color = $data['color'];
        $package->cost_min = $data['cost_min'];
        $package->cost_max = $data['cost_max'];
        $package->is_active = $data['is_active'] ?? true;

        if ($request->hasFile('image')) {
            $package->deleteImage();
            $package->image = $request->file('image')->store('packages', 'public');
        } elseif ($request->boolean('remove_image')) {
            $package->deleteImage();
            $package->image = null;
        }

        $package->save();

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => ['item' => (new PackageResource($package->fresh()))->resolve($request)],
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $package = Package::findOrFail($id);
        $package->deleteImage();
        $package->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully',
        ]);
    }

    /** Drag/up-down reorder: { ids: [3,1,2] } */
    public function reorder(Request $request): JsonResponse
    {
        $ids = (array) $request->input('ids', []);
        $ids = array_values(array_filter(array_map('intval', $ids)));

        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                Package::where('id', $id)->update(['sort' => $index + 1]);
            }
        });

        return response()->json(['status' => true, 'message' => 'Order saved']);
    }
}
