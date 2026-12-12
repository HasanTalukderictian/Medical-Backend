<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderSisterRequest;
use App\Http\Requests\Admin\SisterConcernRequest;
use App\Http\Resources\SisterConcernResource;
use App\Models\SisterConcern;
use App\Models\SisterSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ADMIN > COMPANY > SISTER CONCERNS > COMPANIES
 * POST   /api/admin/sister-concerns/companies              (multipart: logo, image)
 * PUT    /api/admin/sister-concerns/companies/{concern}    (chobi thakle POST + _method=PUT)
 * DELETE /api/admin/sister-concerns/companies/{concern}
 * POST   /api/admin/sister-concerns/companies/reorder      ids[]
 */
class SisterConcernController extends Controller
{
    private const TEXT_FIELDS = ['name', 'short', 'url', 'domain', 'category', 'subtitle', 'color', 'tagline', 'text'];

    public function store(SisterConcernRequest $request): JsonResponse
    {
        if (SisterConcern::count() >= SisterConcern::MAX_ITEMS) {
            return $this->fail('You can add up to '.SisterConcern::MAX_ITEMS.' companies.');
        }

        $newPaths = $this->storeImages($request);

        try {
            $concern = DB::transaction(function () use ($request, $newPaths) {
                $values = $this->textValues($request);
                $values['slug'] = SisterConcern::uniqueSlug($values['name']);
                $values['is_internal'] = $request->boolean('is_internal');
                $values['services'] = $request->has('services') ? $this->servicesValue($request) : null;
                $values['color'] = $values['color'] ?? '#00924c';
                $values['is_active'] = $request->boolean('is_active', true);
                $values['sort_order'] = SisterConcern::nextSortOrder();
                $values['created_by'] = $request->user()->id;
                $values['updated_by'] = $request->user()->id;
                foreach ($newPaths as $column => $path) {
                    $values[$column] = $path;
                }

                $concern = SisterConcern::create($values);
                if ($request->boolean('is_group_head')) {
                    $concern->makeGroupHead();
                }

                return $concern;
            });
        } catch (Throwable $e) {
            foreach ($newPaths as $path) {
                SisterSetting::deleteFile($path);
            }
            throw $e;
        }

        return response()->json([
            'status' => true,
            'message' => 'Company added successfully',
            'data' => new SisterConcernResource($concern->fresh()),
        ], 201);
    }

    public function update(SisterConcernRequest $request, SisterConcern $concern): JsonResponse
    {
        $newPaths = $this->storeImages($request);
        $oldPaths = [];

        try {
            DB::transaction(function () use ($request, $concern, $newPaths, &$oldPaths) {
                $values = $this->textValues($request);
                if ($request->has('is_internal')) {
                    $values['is_internal'] = $request->boolean('is_internal');
                }
                if ($request->has('services')) {
                    $values['services'] = $this->servicesValue($request);
                }
                if ($request->has('is_active')) {
                    $values['is_active'] = $request->boolean('is_active');
                }

                foreach (SisterConcern::IMAGES as $field => $column) {
                    if (isset($newPaths[$column])) {
                        $oldPaths[] = $concern->{$column};
                        $values[$column] = $newPaths[$column];
                    } elseif ($request->boolean('remove_'.$field)) {
                        $oldPaths[] = $concern->{$column};
                        $values[$column] = null;
                    }
                }

                $values['updated_by'] = $request->user()->id;
                $concern->update($values);

                if ($request->has('is_group_head')) {
                    if ($request->boolean('is_group_head')) {
                        $concern->makeGroupHead();
                    } elseif ($concern->is_group_head) {
                        $concern->update(['is_group_head' => false]);
                    }
                }
            });
        } catch (Throwable $e) {
            foreach ($newPaths as $path) {
                SisterSetting::deleteFile($path);
            }
            throw $e;
        }

        // Save hoye gele purono chobi muche dei
        foreach ($oldPaths as $path) {
            SisterSetting::deleteFile($path);
        }

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new SisterConcernResource($concern->fresh()),
        ]);
    }

    public function destroy(SisterConcern $concern): JsonResponse
    {
        $concern->delete();
        $concern->deleteFiles();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderSisterRequest $request): JsonResponse
    {
        if (! SisterConcern::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every company to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => SisterConcernResource::collection(SisterConcern::ordered()->get()),
        ]);
    }

    /* ---------------- helpers ---------------- */

    /** logo/image thakle store kore: column => path */
    private function storeImages(SisterConcernRequest $request): array
    {
        $paths = [];
        foreach (SisterConcern::IMAGES as $field => $column) {
            if ($request->hasFile($field)) {
                $paths[$column] = $request->file($field)->store(SisterSetting::DIR, SisterSetting::DISK);
            }
        }

        return $paths;
    }

    /** Pathano lekha gula; faka string -> null */
    private function textValues(SisterConcernRequest $request): array
    {
        $data = $request->validated();
        $values = [];
        foreach (self::TEXT_FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $v = $data[$key];
                $values[$key] = $v === '' ? null : $v;
            }
        }

        return $values;
    }

    private function servicesValue(SisterConcernRequest $request): ?array
    {
        $list = $request->validated()['services'] ?? [];

        return count($list) ? array_values($list) : null;
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
