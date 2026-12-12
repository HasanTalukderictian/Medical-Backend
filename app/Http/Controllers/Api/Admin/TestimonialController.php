<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderTestimonialsRequest;
use App\Http\Requests\Admin\StoreTestimonialRequest;
use App\Http\Requests\Admin\UpdateTestimonialRequest;
use App\Http\Requests\Admin\UpdateTestimonialSettingsRequest;
use App\Http\Resources\TestimonialResource;
use App\Http\Resources\TestimonialSettingResource;
use App\Models\Testimonial;
use App\Models\TestimonialSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ADMIN > HOME > TESTIMONIALS
 * GET    /api/admin/testimonials                 -> lekha + shob review (inactive o) + limits
 * PUT    /api/admin/testimonials/settings        -> bam pasher lekha / button / auto time save
 * POST   /api/admin/testimonials                 -> notun review (photo optional)
 * PUT    /api/admin/testimonials/{testimonial}   -> review bodlano
 * DELETE /api/admin/testimonials/{testimonial}   -> review + photo file muche
 * POST   /api/admin/testimonials/reorder         -> order bodlano (ids[])
 */
class TestimonialController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new TestimonialSettingResource(TestimonialSetting::current()),
                'testimonials' => TestimonialResource::collection(Testimonial::ordered()->get()),
                'limits' => [
                    'max_testimonials' => Testimonial::MAX_TESTIMONIALS,
                    'max_text' => Testimonial::MAX_TEXT,
                    'max_image_kb' => Testimonial::MAX_IMAGE_KB,
                    'min_image_size' => Testimonial::MIN_IMAGE_SIZE,
                    'min_seconds' => TestimonialSetting::MIN_SECONDS,
                    'max_seconds' => TestimonialSetting::MAX_SECONDS,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateTestimonialSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = TestimonialSetting::query()->lockForUpdate()->first() ?? new TestimonialSetting();

            $setting->fill([
                'label' => $data['label'] ?? null,
                'heading' => $data['heading'],
                'highlight' => $data['highlight'] ?? null,
                'heading_end' => $data['heading_end'] ?? null,
                'subtitle' => $data['subtitle'] ?? null,
                'button_label' => $data['button_label'] ?? null,
                'button_link' => $data['button_link'] ?? null,
                'auto_seconds' => (int) $data['auto_seconds'],
                'updated_by' => $request->user()->id,
            ])->save();

            return $setting;
        });

        return response()->json([
            'status' => true,
            'message' => 'Section text saved successfully',
            'data' => new TestimonialSettingResource($setting),
        ]);
    }

    public function store(StoreTestimonialRequest $request): JsonResponse
    {
        if (Testimonial::count() >= Testimonial::MAX_TESTIMONIALS) {
            return $this->fail('You can add up to '.Testimonial::MAX_TESTIMONIALS.' reviews. Delete one first.');
        }

        // Random naame file save (user er deya naam use hoy na)
        $path = $request->hasFile('image')
            ? $request->file('image')->store(Testimonial::DIR, Testimonial::DISK)
            : null;

        try {
            $item = DB::transaction(fn () => Testimonial::create([
                'name' => $request->input('name'),
                'location' => $request->input('location') ?: null,
                'tag' => $request->input('tag') ?: null,
                'rating' => (int) $request->input('rating'),
                'text' => $request->input('text'),
                'image_path' => $path,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => (int) Testimonial::max('sort_order') + 1,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]));
        } catch (Throwable $e) {
            // Database e save na hole upload kora file muche feli
            if ($path) {
                (new Testimonial())->deleteImageFile($path);
            }
            throw $e;
        }

        return response()->json([
            'status' => true,
            'message' => 'Review added successfully',
            'data' => new TestimonialResource($item),
        ], 201);
    }

    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial): JsonResponse
    {
        $oldPath = $testimonial->image_path;
        $newPath = $request->hasFile('image')
            ? $request->file('image')->store(Testimonial::DIR, Testimonial::DISK)
            : null;
        $removeImage = ! $newPath && $request->boolean('remove_image');

        try {
            DB::transaction(function () use ($request, $testimonial, $newPath, $removeImage) {
                $data = $request->safe()->only(['name', 'text']);

                foreach (['location', 'tag'] as $key) {
                    if ($request->has($key)) {
                        $data[$key] = $request->input($key) ?: null;
                    }
                }
                if ($request->has('rating')) {
                    $data['rating'] = (int) $request->input('rating');
                }
                if ($request->has('is_active')) {
                    $data['is_active'] = $request->boolean('is_active');
                }
                if ($newPath) {
                    $data['image_path'] = $newPath;
                } elseif ($removeImage) {
                    $data['image_path'] = null;
                }
                $data['updated_by'] = $request->user()->id;

                $testimonial->update($data);
            });
        } catch (Throwable $e) {
            if ($newPath) {
                $testimonial->deleteImageFile($newPath);
            }
            throw $e;
        }

        // Save hoye gele tarpor purono chobi muchi
        if (($newPath || $removeImage) && $oldPath && $oldPath !== $newPath) {
            $testimonial->deleteImageFile($oldPath);
        }

        return response()->json([
            'status' => true,
            'message' => 'Review updated successfully',
            'data' => new TestimonialResource($testimonial->fresh()),
        ]);
    }

    public function destroy(Testimonial $testimonial): JsonResponse
    {
        $testimonial->delete(); // model event photo file muche dey

        return response()->json([
            'status' => true,
            'message' => 'Review deleted successfully',
        ]);
    }

    public function reorder(ReorderTestimonialsRequest $request): JsonResponse
    {
        $ids = array_map('intval', $request->input('ids'));
        $all = Testimonial::pluck('id')->map(fn ($id) => (int) $id)->all();

        sort($all);
        $check = $ids;
        sort($check);
        if ($check !== $all) {
            return $this->fail('Send the id of every review to change the order.');
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                Testimonial::whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });

        // update() query model event chalay na, tai nije cache muchi
        Cache::forget(TestimonialSetting::CACHE_KEY);

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => TestimonialResource::collection(Testimonial::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
