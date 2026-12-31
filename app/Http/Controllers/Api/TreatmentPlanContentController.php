<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TpCountry;
use App\Models\TpDepartment;
use App\Models\TpDoctor;
use App\Models\TpHospital;
use App\Models\TpSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TreatmentPlanContentController extends Controller
{
    /* department icon gula (admin picker) */
    private array $icons = ['heart', 'bone', 'brain', 'ribbon', 'stomach', 'kidney', 'baby', 'eye', 'ear', 'pulse', 'plus'];

    /* ---------------- type -> model map ---------------- */
    private function modelFor(string $type)
    {
        $map = [
            'departments' => TpDepartment::class,
            'countries'   => TpCountry::class,
            'hospitals'   => TpHospital::class,
            'doctors'     => TpDoctor::class,
        ];
        abort_unless(isset($map[$type]), 404, 'Unknown type.');
        return $map[$type];
    }

    /* request theke array (JSON string hole decode kore) */
    private function arr(Request $request, string $key): array
    {
        $v = $request->input($key);
        if (is_string($v)) {
            $d = json_decode($v, true);
            return is_array($d) ? $d : [];
        }
        return is_array($v) ? $v : [];
    }

    private function uniqueSlug(string $model, string $base, $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(6);
        $base = $slug;
        $i = 1;
        while ($model::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . (++$i);
        }
        return $slug;
    }

    /* =====================================================
       PUBLIC — website er jonno (shudhu active, frontend shape)
       ===================================================== */
    public function content()
    {
        $settings = TpSetting::query()->first();

        return response()->json([
            'data' => [
                'settings'    => $this->publicSettings($settings),
                'departments' => TpDepartment::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($d) => $this->pubDepartment($d)),
                'countries'   => TpCountry::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($c) => $this->pubCountry($c)),
                'hospitals'   => TpHospital::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($h) => $this->pubHospital($h)),
                'doctors'     => TpDoctor::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($x) => $this->pubDoctor($x)),
            ],
        ]);
    }

    /* =====================================================
       ADMIN — shob data (active + inactive) + meta
       ===================================================== */
    public function adminIndex()
    {
        $countries = TpCountry::orderBy('sort_order')->get();
        $departments = TpDepartment::orderBy('sort_order')->get();
        $hospitals = TpHospital::orderBy('sort_order')->get();
        $doctors = TpDoctor::orderBy('sort_order')->get();

        return response()->json([
            'data' => [
                'settings'    => $this->publicSettings(TpSetting::query()->first()),
                'departments' => $departments->map(fn ($d) => $this->rowDepartment($d)),
                'countries'   => $countries->map(fn ($c) => $this->rowCountry($c)),
                'hospitals'   => $hospitals->map(fn ($h) => $this->rowHospital($h)),
                'doctors'     => $doctors->map(fn ($x) => $this->rowDoctor($x)),
                'meta'        => [
                    'icons'            => $this->icons,
                    'country_options'  => $countries->map(fn ($c) => ['slug' => $c->slug, 'name' => $c->name]),
                    'dept_options'     => $departments->map(fn ($d) => ['slug' => $d->slug, 'name' => $d->name]),
                    'hospital_options' => $hospitals->map(fn ($h) => ['slug' => $h->slug, 'name' => $h->name, 'country_slug' => $h->country_slug, 'depts' => $h->depts ?: []]),
                ],
            ],
        ]);
    }

    /* =====================================================
       ADMIN — settings (page text)
       ===================================================== */
    public function saveSettings(Request $request)
    {
        $data = $request->validate([
            'hero_eyebrow'       => 'nullable|string|max:150',
            'hero_title'         => 'nullable|string|max:150',
            'hero_highlight'     => 'nullable|string|max:80',
            'hero_text'          => 'nullable|string|max:600',
            'contact_phone'      => 'nullable|string|max:40',
            'contact_phone_link' => 'nullable|string|max:60',
            'contact_whatsapp'   => 'nullable|string|max:120',
            'notice_title'       => 'nullable|string|max:120',
            'notice_text'        => 'nullable|string|max:800',
        ]);

        $data['hero_points'] = array_values(array_filter(array_map('trim', $this->arr($request, 'hero_points'))));

        // trust: [{icon,title,text}]
        $trust = [];
        foreach ($this->arr($request, 'trust') as $t) {
            if (!is_array($t)) continue;
            $title = trim($t['title'] ?? '');
            if ($title === '') continue;
            $trust[] = [
                'icon'  => $t['icon'] ?? 'shield',
                'title' => $title,
                'text'  => trim($t['text'] ?? ''),
            ];
        }
        $data['trust'] = $trust;

        $settings = TpSetting::query()->first();
        if ($settings) {
            $settings->update($data);
        } else {
            $settings = TpSetting::create($data);
        }

        return response()->json(['message' => 'Saved.', 'data' => $this->publicSettings($settings)]);
    }

    /* =====================================================
       ADMIN — list item: create
       ===================================================== */
    public function store(Request $request, string $type)
    {
        $model = $this->modelFor($type);
        $data = $this->validated($request, $type, true);

        $data['slug'] = $this->uniqueSlug($model, $request->input('name', $type));
        $data['is_active'] = $request->input('is_active', '1') == '1';
        $data['sort_order'] = ((int) $model::max('sort_order')) + 1;

        if ($type === 'hospitals' && $request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('tp-hospitals', 'public');
        }

        $item = $model::create($data);

        return response()->json(['message' => 'Added.', 'data' => $this->adminRow($type, $item)], 201);
    }

    /* =====================================================
       ADMIN — list item: update
       ===================================================== */
    public function update(Request $request, string $type, int $id)
    {
        $model = $this->modelFor($type);
        $item = $model::findOrFail($id);
        $data = $this->validated($request, $type, false);

        // is_active toggle
        if ($request->has('is_active')) {
            $data['is_active'] = $request->input('is_active') == '1';
        }

        // hospital image
        if ($type === 'hospitals') {
            if ($request->hasFile('image')) {
                if ($item->image) Storage::disk('public')->delete($item->image);
                $data['image'] = $request->file('image')->store('tp-hospitals', 'public');
            } elseif ($request->input('remove_image') == '1') {
                if ($item->image) Storage::disk('public')->delete($item->image);
                $data['image'] = null;
            }
        }

        $item->update($data);

        return response()->json(['message' => 'Saved.', 'data' => $this->adminRow($type, $item)]);
    }

    /* =====================================================
       ADMIN — delete
       ===================================================== */
    public function destroy(string $type, int $id)
    {
        $model = $this->modelFor($type);
        $item = $model::findOrFail($id);

        if ($type === 'hospitals' && $item->image) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();

        return response()->json(['message' => 'Deleted.']);
    }

    /* =====================================================
       ADMIN — reorder (ids[] = notun order e DB id)
       ===================================================== */
    public function reorder(Request $request, string $type)
    {
        $model = $this->modelFor($type);
        $ids = $request->input('ids', []);
        foreach ($ids as $index => $id) {
            $model::where('id', $id)->update(['sort_order' => $index]);
        }
        $rows = $model::orderBy('sort_order')->get()->map(fn ($x) => $this->adminRow($type, $x));
        return response()->json(['message' => 'Reordered.', 'data' => $rows]);
    }

    /* =====================================================
       VALIDATION (per type)
       ===================================================== */
    private function validated(Request $request, string $type, bool $isNew): array
    {
        $req = $isNew ? 'required' : 'sometimes|required';

        if ($type === 'departments') {
            $v = $request->validate([
                'name'     => "$req|string|max:120",
                'sub'      => 'nullable|string|max:120',
                'icon'     => 'nullable|string|max:40',
                'cost_min' => 'nullable|numeric|min:0',
                'cost_max' => 'nullable|numeric|min:0',
            ]);
            $v['examples'] = array_values(array_filter(array_map('trim', $this->arr($request, 'examples'))));
            if ($request->filled('icon')) $v['icon'] = $request->input('icon');
            $v['cost_min'] = (int) $request->input('cost_min', 0);
            $v['cost_max'] = (int) $request->input('cost_max', 0);
            return $v;
        }

        if ($type === 'countries') {
            return $request->validate([
                'name'   => "$req|string|max:120",
                'code'   => 'nullable|string|max:8',
                'flag'   => 'nullable|string|max:16',
                'note'   => 'nullable|string|max:150',
                'flight' => 'nullable|string|max:60',
                'visa'   => 'nullable|string|max:60',
                'factor' => 'nullable|numeric|min:0',
            ]);
        }

        if ($type === 'hospitals') {
            $v = $request->validate([
                'name'         => "$req|string|max:160",
                'city'         => 'nullable|string|max:120',
                'country_slug' => "$req|string|max:120",
                'rating'       => 'nullable|numeric|min:0|max:5',
                'beds'         => 'nullable|integer|min:0',
                'factor'       => 'nullable|numeric|min:0',
                'image'        => 'nullable|file|image|max:4096',
            ]);
            unset($v['image']); // file alada handle hoy
            $v['depts'] = array_values(array_filter(array_map('trim', $this->arr($request, 'depts'))));
            return $v;
        }

        // doctors
        $v = $request->validate([
            'name'          => "$req|string|max:160",
            'title'         => 'nullable|string|max:200',
            'hospital_slug' => "$req|string|max:120",
            'dept_slug'     => "$req|string|max:120",
            'experience'    => 'nullable|integer|min:0|max:80',
            'fee'           => 'nullable|numeric|min:0',
        ]);
        $v['languages'] = array_values(array_filter(array_map('trim', $this->arr($request, 'languages'))));
        return $v;
    }

    /* =====================================================
       ADMIN row (raw + image_url)
       ===================================================== */
    private function adminRow(string $type, $m)
    {
        return match ($type) {
            'departments' => $this->rowDepartment($m),
            'countries'   => $this->rowCountry($m),
            'hospitals'   => $this->rowHospital($m),
            default       => $this->rowDoctor($m),
        };
    }

    private function rowDepartment($d): array
    {
        return [
            'id' => $d->id, 'slug' => $d->slug, 'name' => $d->name, 'sub' => $d->sub,
            'icon' => $d->icon, 'examples' => $d->examples ?: [],
            'cost_min' => (int) $d->cost_min, 'cost_max' => (int) $d->cost_max,
            'is_active' => (bool) $d->is_active, 'sort_order' => $d->sort_order,
        ];
    }

    private function rowCountry($c): array
    {
        return [
            'id' => $c->id, 'slug' => $c->slug, 'name' => $c->name, 'code' => $c->code,
            'flag' => $c->flag, 'note' => $c->note, 'flight' => $c->flight, 'visa' => $c->visa,
            'factor' => (float) $c->factor, 'is_active' => (bool) $c->is_active, 'sort_order' => $c->sort_order,
        ];
    }

    private function rowHospital($h): array
    {
        return [
            'id' => $h->id, 'slug' => $h->slug, 'name' => $h->name, 'city' => $h->city,
            'country_slug' => $h->country_slug, 'depts' => $h->depts ?: [],
            'rating' => (float) $h->rating, 'beds' => (int) $h->beds, 'factor' => (float) $h->factor,
            'image' => $h->image, 'image_url' => $h->image ? Storage::disk('public')->url($h->image) : null,
            'is_active' => (bool) $h->is_active, 'sort_order' => $h->sort_order,
        ];
    }

    private function rowDoctor($x): array
    {
        return [
            'id' => $x->id, 'slug' => $x->slug, 'name' => $x->name, 'title' => $x->title,
            'hospital_slug' => $x->hospital_slug, 'dept_slug' => $x->dept_slug,
            'experience' => (int) $x->experience, 'languages' => $x->languages ?: [],
            'fee' => (int) $x->fee, 'is_active' => (bool) $x->is_active, 'sort_order' => $x->sort_order,
        ];
    }

    /* =====================================================
       PUBLIC shape (treatmentPlanData.js er moto)
       ===================================================== */
    private function publicSettings($s): array
    {
        if (!$s) {
            return [
                'hero_eyebrow' => '', 'hero_title' => '', 'hero_highlight' => '', 'hero_text' => '',
                'hero_points' => [], 'contact_phone' => '', 'contact_phone_link' => '', 'contact_whatsapp' => '',
                'notice_title' => '', 'notice_text' => '', 'trust' => [],
            ];
        }
        return [
            'hero_eyebrow' => (string) $s->hero_eyebrow,
            'hero_title' => (string) $s->hero_title,
            'hero_highlight' => (string) $s->hero_highlight,
            'hero_text' => (string) $s->hero_text,
            'hero_points' => $s->hero_points ?: [],
            'contact_phone' => (string) $s->contact_phone,
            'contact_phone_link' => (string) $s->contact_phone_link,
            'contact_whatsapp' => (string) $s->contact_whatsapp,
            'notice_title' => (string) $s->notice_title,
            'notice_text' => (string) $s->notice_text,
            'trust' => $s->trust ?: [],
        ];
    }

    private function pubDepartment($d): array
    {
        return [
            'id' => $d->slug, 'name' => $d->name, 'sub' => $d->sub, 'icon' => $d->icon,
            'examples' => $d->examples ?: [], 'cost' => [(int) $d->cost_min, (int) $d->cost_max],
        ];
    }

    private function pubCountry($c): array
    {
        return [
            'id' => $c->slug, 'name' => $c->name, 'code' => $c->code, 'flag' => $c->flag,
            'note' => $c->note, 'flight' => $c->flight, 'visa' => $c->visa, 'factor' => (float) $c->factor,
        ];
    }

    private function pubHospital($h): array
    {
        return [
            'id' => $h->slug, 'name' => $h->name, 'city' => $h->city, 'country' => $h->country_slug,
            'depts' => $h->depts ?: [], 'rating' => (float) $h->rating, 'beds' => (int) $h->beds,
            'factor' => (float) $h->factor, 'image' => $h->image ? Storage::disk('public')->url($h->image) : null,
        ];
    }

    private function pubDoctor($x): array
    {
        return [
            'id' => $x->slug, 'hospital' => $x->hospital_slug, 'dept' => $x->dept_slug,
            'name' => $x->name, 'title' => $x->title, 'experience' => (int) $x->experience,
            'languages' => $x->languages ?: [], 'fee' => (int) $x->fee,
        ];
    }
}
