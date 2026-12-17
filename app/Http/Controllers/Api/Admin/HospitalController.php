<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HospitalRequest;
use App\Http\Resources\HospitalResource;
use App\Models\Hospital;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * ADMIN > HOSPITALS
 * GET    /api/admin/hospitals          shob hospital (hidden o) - admin nijei filter kore
 * POST   /api/admin/hospitals          notun (form-data, cover + gallery shoho)
 * PUT    /api/admin/hospitals/{id}     edit / show-hide (POST + _method=PUT)
 * DELETE /api/admin/hospitals/{id}     cover + gallery chobi o muche jay
 */
class HospitalController extends Controller
{
    /** Puro form theke ashle ei list gula na thakle = khali (FormData te khali list jay na) */
    private const LISTS = ['accreditations', 'highlights', 'facilities', 'treatments'];

    public function index(Request $request): JsonResponse
    {
        $items = Hospital::query()->ordered()->get();

        return response()->json([
            'status' => true,
            'data' => HospitalResource::collection($items)->resolve($request),
            'countries' => Hospital::COUNTRIES,
        ]);
    }

    public function store(HospitalRequest $request): JsonResponse
    {
        $values = $this->values($request, true);
        $this->checkGalleryCount($request, []);

        if ($request->hasFile('image')) {
            $values['image'] = $request->file('image')->store(Hospital::IMAGE_DIR, 'public');
        }
        $values['gallery'] = $this->storeGallery($request);
        $values['updated_by'] = $request->user()->id;

        $hospital = Hospital::create($values);

        return response()->json([
            'status' => true,
            'message' => 'Hospital added successfully',
            'data' => (new HospitalResource($hospital->fresh()))->resolve($request),
        ], 201);
    }

    public function update(HospitalRequest $request, Hospital $hospital): JsonResponse
    {
        $values = $this->values($request, false);
        $disk = Storage::disk('public');
        $fullForm = $request->has('name');

        // Gallery: puro form ashle gallery_keep e je path nai, sheta muche jay
        $oldGallery = array_values(array_filter((array) $hospital->gallery, 'is_string'));
        $keep = $oldGallery;
        if ($fullForm || $request->has('gallery_keep')) {
            $wanted = (array) $request->input('gallery_keep', []);
            $keep = array_values(array_filter($oldGallery, function ($p) use ($wanted) {
                return in_array($p, $wanted, true);
            }));
        }
        $this->checkGalleryCount($request, $keep);

        // Cover: notun chobi = ager ta muche notun ta. remove_image=1 = chobi chara.
        $toDelete = array_values(array_diff($oldGallery, $keep));
        if ($request->hasFile('image')) {
            if ($hospital->image) {
                $toDelete[] = $hospital->image;
            }
            $values['image'] = $request->file('image')->store(Hospital::IMAGE_DIR, 'public');
        } elseif ($request->boolean('remove_image') && $hospital->image) {
            $toDelete[] = $hospital->image;
            $values['image'] = null;
        }

        $newGallery = $this->storeGallery($request);
        if ($newGallery || $keep !== $oldGallery) {
            $values['gallery'] = array_merge($keep, $newGallery);
        }

        $values['updated_by'] = $request->user()->id;
        $hospital->fill($values)->save();

        if ($toDelete) {
            $disk->delete($toDelete);
        }

        return response()->json([
            'status' => true,
            'message' => 'Hospital saved successfully',
            'data' => (new HospitalResource($hospital->fresh()))->resolve($request),
        ]);
    }

    public function destroy(Hospital $hospital): JsonResponse
    {
        $hospital->delete();

        return response()->json(['status' => true, 'message' => 'Hospital deleted successfully']);
    }

    /** Thaka + notun gallery chobi GALLERY_MAX er beshi na */
    private function checkGalleryCount(HospitalRequest $request, array $keep): void
    {
        $new = $request->file('gallery');
        $count = count($keep) + (is_array($new) ? count($new) : 0);
        if ($count > Hospital::GALLERY_MAX) {
            throw ValidationException::withMessages([
                'gallery' => 'The gallery can have up to '.Hospital::GALLERY_MAX.' photos.',
            ]);
        }
    }

    private function storeGallery(HospitalRequest $request): array
    {
        $paths = [];
        $files = $request->file('gallery');
        foreach (is_array($files) ? $files : [] as $file) {
            $paths[] = $file->store(Hospital::GALLERY_DIR, 'public');
        }

        return $paths;
    }

    /** Validated data -> table er column */
    private function values(HospitalRequest $request, bool $isNew): array
    {
        $data = $request->validated();
        $values = [];
        $keys = [
            'name', 'country', 'city', 'address', 'beds', 'rating', 'reviews', 'founded', 'description', 'about',
            'specialties', 'accreditations', 'highlights', 'facilities', 'treatments',
        ];
        foreach ($keys as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }

        if ($isNew || $request->has('name')) {
            foreach (self::LISTS as $key) {
                if (! array_key_exists($key, $values)) {
                    $values[$key] = [];
                }
            }
        }
        if (array_key_exists('rating', $values) && $values['rating'] !== null) {
            $values['rating'] = round((float) $values['rating'], 1);
        }

        if ($request->has('active')) {
            $values['is_active'] = $request->boolean('active');
        } elseif ($isNew) {
            $values['is_active'] = true;
        }
        if ($request->has('featured')) {
            $values['is_featured'] = $request->boolean('featured');
        }

        return $values;
    }
}
