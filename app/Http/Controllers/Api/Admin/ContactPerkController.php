<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContactPerkRequest;
use App\Http\Requests\Admin\ReorderContactPerksRequest;
use App\Http\Resources\ContactPerkResource;
use App\Models\ContactPerk;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > CONTACT PAGE > PERK CARD ("Quick Response" ...)
 * POST   /api/admin/contact-page/perks
 * PUT    /api/admin/contact-page/perks/{id}
 * DELETE /api/admin/contact-page/perks/{id}
 * POST   /api/admin/contact-page/perks/reorder     ids[]
 */
class ContactPerkController extends Controller
{
    public function store(ContactPerkRequest $request): JsonResponse
    {
        if (ContactPerk::count() >= ContactPerk::MAX_ITEMS) {
            return response()->json(['status' => false, 'message' => 'You can add up to '.ContactPerk::MAX_ITEMS.' cards.'], 422);
        }

        $values = $this->values($request);
        $values['is_active'] = $request->boolean('is_active', true);
        $values['sort_order'] = ContactPerk::nextSortOrder();
        $values['created_by'] = $request->user()->id;
        $values['updated_by'] = $request->user()->id;

        $item = ContactPerk::create($values);

        return response()->json([
            'status' => true,
            'message' => 'Card added successfully',
            'data' => new ContactPerkResource($item->fresh()),
        ], 201);
    }

    public function update(ContactPerkRequest $request, int $id): JsonResponse
    {
        $item = ContactPerk::findOrFail($id);

        $values = $this->values($request);
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $values['updated_by'] = $request->user()->id;
        $item->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new ContactPerkResource($item->fresh()),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        ContactPerk::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderContactPerksRequest $request): JsonResponse
    {
        if (! ContactPerk::reorderTo($request->input('ids'))) {
            return response()->json(['status' => false, 'message' => 'Send the id of every card to change the order.'], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => ContactPerkResource::collection(ContactPerk::ordered()->get()),
        ]);
    }

    /** Validated data (khali lekha = null) */
    private function values(ContactPerkRequest $request): array
    {
        $data = $request->validated();
        $values = [];
        foreach (['title', 'text'] as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }

        return $values;
    }
}
