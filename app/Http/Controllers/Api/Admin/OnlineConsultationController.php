<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOnlineConsultationRequest;
use App\Http\Resources\OnlineConsultationResource;
use App\Models\OnlineConsultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ADMIN > HOME > ONLINE CONSULTATION
 * GET /api/admin/online-consultation  -> section er data + chobir limit
 * PUT /api/admin/online-consultation  -> save (form-data hole POST + _method=PUT)
 */
class OnlineConsultationController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'section' => new OnlineConsultationResource(OnlineConsultation::current()),
                'limits' => [
                    'max_image_kb' => OnlineConsultation::MAX_IMAGE_KB,
                    'min_image_width' => OnlineConsultation::MIN_IMAGE_WIDTH,
                    'min_image_height' => OnlineConsultation::MIN_IMAGE_HEIGHT,
                ],
            ],
        ]);
    }

    public function update(UpdateOnlineConsultationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $section = OnlineConsultation::current();
        $oldPath = $section->image_path;

        // Random naame file save (user er deya naam use hoy na)
        $newPath = $request->hasFile('image')
            ? $request->file('image')->store(OnlineConsultation::DIR, OnlineConsultation::DISK)
            : null;
        $removeImage = ! $newPath && $request->boolean('remove_image');

        try {
            DB::transaction(function () use ($section, $data, $request, $newPath, $removeImage) {
                $fill = [
                    'heading' => $data['heading'],
                    'eyebrow' => $data['eyebrow'] ?? null,
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'button_label' => $data['button_label'] ?? null,
                    'button_link' => $data['button_link'] ?? null,
                    'image_alt' => $data['image_alt'] ?? null,
                    'updated_by' => $request->user()->id,
                ];
                if ($request->has('is_active')) {
                    $fill['is_active'] = $request->boolean('is_active');
                }
                if ($newPath) {
                    $fill['image_path'] = $newPath;
                } elseif ($removeImage) {
                    $fill['image_path'] = null;
                }

                $section->fill($fill)->save();
            });
        } catch (Throwable $e) {
            // Database e save na hole upload kora file muche feli
            if ($newPath) {
                $section->deleteImageFile($newPath);
            }
            throw $e;
        }

        // Save hoye gele tarpor purono chobi muchi
        if (($newPath || $removeImage) && $oldPath && $oldPath !== $newPath) {
            $section->deleteImageFile($oldPath);
        }

        return response()->json([
            'status' => true,
            'message' => 'Online consultation saved successfully',
            'data' => new OnlineConsultationResource($section->fresh()),
        ]);
    }
}
