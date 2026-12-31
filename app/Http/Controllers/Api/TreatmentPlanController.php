<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTreatmentPlanRequest;
use App\Models\TreatmentPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TreatmentPlanController extends Controller
{
    public function store(StoreTreatmentPlanRequest $request)
    {
        $data = $request->validated();

        $paths = [];
        if ($request->hasFile('reports')) {
            foreach ($request->file('reports') as $file) {
                $paths[] = $file->store('treatment-reports', 'public');
            }
        }
        $data['reports'] = $paths;
        $data['status']  = 'new';
        $data['ref']     = 'TP-' . strtoupper(Str::random(6));

        $plan = TreatmentPlan::create($data);

        return response()->json([
            'message' => 'Your query has been received.',
            'ref'     => $plan->ref,
            'data'    => $plan,
        ], 201);
    }

    public function index(Request $request)
    {
        $query = TreatmentPlan::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($w) use ($s) {
                $w->where('patient_name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('ref', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        return response()->json($query->paginate(15));
    }

    public function show(TreatmentPlan $treatmentPlan)
    {
        return response()->json($treatmentPlan);
    }

    public function update(Request $request, TreatmentPlan $treatmentPlan)
    {
        $data = $request->validate([
            'status'     => 'nullable|in:new,contacted,in_progress,closed',
            'admin_note' => 'nullable|string|max:3000',
        ]);

        $treatmentPlan->update($data);

        return response()->json([
            'message' => 'Updated.',
            'data'    => $treatmentPlan,
        ]);
    }

    public function destroy(TreatmentPlan $treatmentPlan)
    {
        foreach ((array) $treatmentPlan->reports as $path) {
            Storage::disk('public')->delete($path);
        }
        $treatmentPlan->delete();

        return response()->json(['message' => 'Deleted.']);
    }
}
