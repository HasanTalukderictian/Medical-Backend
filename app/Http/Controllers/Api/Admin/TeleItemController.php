<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderTeleRequest;
use App\Http\Requests\Admin\TeleItemRequest;
use App\Http\Resources\TeleItemResource;
use App\Models\TeleHighlight;
use App\Models\TeleNotice;
use App\Models\TeleSetting;
use App\Models\TeleStep;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > TELE CONSULTATION > LIST (highlights | steps | notices)
 * POST   /api/admin/tele-consultation/{list}             (step e chobi: multipart "image")
 * PUT    /api/admin/tele-consultation/{list}/{id}
 * DELETE /api/admin/tele-consultation/{list}/{id}
 * POST   /api/admin/tele-consultation/{list}/reorder     ids[]
 */
class TeleItemController extends Controller
{
    public const LISTS = [
        'highlights' => TeleHighlight::class,
        'steps' => TeleStep::class,
        'notices' => TeleNotice::class,
    ];

    private const NAMES = [
        'highlights' => ['one' => 'highlight', 'many' => 'highlights'],
        'steps' => ['one' => 'step', 'many' => 'steps'],
        'notices' => ['one' => 'notice', 'many' => 'notices'],
    ];

    public function store(TeleItemRequest $request, string $list): JsonResponse
    {
        $model = self::LISTS[$list];
        if ($model::count() >= $model::MAX_ITEMS) {
            return $this->fail('You can add up to '.$model::MAX_ITEMS.' '.self::NAMES[$list]['many'].'.');
        }

        $values = $this->values($request, $model);
        $values['is_active'] = $request->boolean('is_active', true);
        $values['sort_order'] = $model::nextSortOrder();
        $values['created_by'] = $request->user()->id;
        $values['updated_by'] = $request->user()->id;

        $newFile = null;
        if ($list === 'steps' && $request->hasFile('image')) {
            $newFile = $request->file('image')->store(TeleSetting::DIR.'/steps', TeleSetting::DISK);
            $values['image'] = $newFile;
        }

        try {
            $item = $model::create($values);
        } catch (\Throwable $e) {
            TeleSetting::deleteFile($newFile);
            throw $e;
        }

        return response()->json([
            'status' => true,
            'message' => ucfirst(self::NAMES[$list]['one']).' added successfully',
            'data' => new TeleItemResource($item->fresh()),
        ], 201);
    }

    public function update(TeleItemRequest $request, string $list, int $id): JsonResponse
    {
        $model = self::LISTS[$list];
        $item = $model::findOrFail($id);

        $values = $this->values($request, $model);
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $values['updated_by'] = $request->user()->id;

        // Step er chobi: notun dile purono muche, remove_image=1 dile muche
        $oldFile = null;
        $newFile = null;
        if ($list === 'steps') {
            if ($request->hasFile('image')) {
                $newFile = $request->file('image')->store(TeleSetting::DIR.'/steps', TeleSetting::DISK);
                $oldFile = $item->image;
                $values['image'] = $newFile;
            } elseif ($request->boolean('remove_image')) {
                $oldFile = $item->image;
                $values['image'] = null;
            }
        }

        try {
            $item->update($values);
        } catch (\Throwable $e) {
            TeleSetting::deleteFile($newFile);
            throw $e;
        }
        TeleSetting::deleteFile($oldFile);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new TeleItemResource($item->fresh()),
        ]);
    }

    public function destroy(string $list, int $id): JsonResponse
    {
        $model = self::LISTS[$list];
        $model::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderTeleRequest $request, string $list): JsonResponse
    {
        $model = self::LISTS[$list];
        if (! $model::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every '.self::NAMES[$list]['one'].' to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => TeleItemResource::collection($model::ordered()->get()),
        ]);
    }

    /** Validated data theke shudhu model er field (khali lekha = null) */
    private function values(TeleItemRequest $request, string $model): array
    {
        $data = $request->validated();
        $values = [];
        foreach ($model::DATA_FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $v = $data[$key];
                $values[$key] = $v === '' ? null : $v;
            }
        }

        return $values;
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
