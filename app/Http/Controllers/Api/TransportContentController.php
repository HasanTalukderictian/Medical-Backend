<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrSetting;
use App\Models\TrStat;
use App\Models\TrService;
use App\Models\TrJourney;
use App\Models\TrCity;
use App\Models\TrFleet;
use App\Models\TrMobility;
use App\Models\TrPerk;
use App\Models\TrRelated;
use App\Models\TrFaq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TransportContentController extends Controller
{
    /* icon names admin-er dropdown e dekhano hobe (Transport.jsx Icon component onujayi) */
    private array $icons = [
        'plane', 'hospital', 'hotel', 'home', 'wheelchair', 'cross', 'map', 'pin',
        'car', 'users', 'bag', 'shield', 'chat', 'clock', 'calendar', 'stetho',
        'snow', 'wallet', 'phone', 'arrow',
    ];

    /* type => [model, has image column?] */
    private function modelFor(string $type): array
    {
        $map = [
            'stats'    => [TrStat::class, false],
            'services' => [TrService::class, true],
            'journey'  => [TrJourney::class, false],
            'cities'   => [TrCity::class, false],
            'fleet'    => [TrFleet::class, true],
            'mobility' => [TrMobility::class, false],
            'perks'    => [TrPerk::class, false],
            'related'  => [TrRelated::class, false],
            'faqs'     => [TrFaq::class, false],
        ];
        abort_unless(isset($map[$type]), 404, 'Unknown content type');
        return $map[$type];
    }

    /* image disk folder per type */
    private function diskFolder(string $type): string
    {
        return $type === 'services' ? 'tr-services' : 'tr-fleet';
    }

    /* FormData te array JSON-string hoye ashe — decode kori */
    private function arr($value): array
    {
        if (is_array($value)) return array_values(array_filter($value, fn ($v) => $v !== null && $v !== ''));
        if (is_string($value) && $value !== '') {
            $d = json_decode($value, true);
            if (is_array($d)) return array_values(array_filter($d, fn ($v) => $v !== null && $v !== ''));
        }
        return [];
    }

    private function uniqueSlug(string $model, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: Str::random(6);
        $slug = $base;
        $i = 1;
        while ($model::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . (++$i);
        }
        return $slug;
    }

    private function fileUrl(?string $path): ?string
    {
        if (!$path) return null;
        // full URL (seed/demo Unsplash link) hole as-is
        if (Str::startsWith($path, ['http://', 'https://'])) return $path;
        return Storage::disk('public')->url($path);
    }

    /* =====================================================
       PUBLIC — GET /api/transport/content
       ===================================================== */
    public function content()
    {
        $settings = TrSetting::find(1);

        return response()->json([
            'data' => [
                'settings' => $this->settingsOut($settings),
                'stats'    => TrStat::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['value' => $r->value, 'label' => $r->label])->values(),
                'services' => TrService::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => [
                        'id' => $r->slug, 'icon' => $r->icon, 'tab' => $r->tab,
                        'title' => $r->title, 'text' => $r->text,
                        'img' => $this->fileUrl($r->image),
                        'points' => $r->points ?: [],
                    ])->values(),
                'journey' => TrJourney::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['icon' => $r->icon, 'title' => $r->title, 'text' => $r->text])->values(),
                'cities' => TrCity::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => [
                        'city' => $r->city, 'country' => $r->country, 'flag' => $r->flag,
                        'code' => $r->code, 'airport' => $r->airport,
                        'hospitals' => $r->hospitals ?: [], 'link' => $r->link ?: '#',
                    ])->values(),
                'fleet' => TrFleet::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => [
                        'id' => $r->slug, 'name' => $r->name, 'img' => $this->fileUrl($r->image),
                        'seats' => $r->seats, 'bags' => $r->bags, 'tag' => $r->tag,
                        'extra' => $r->extra, 'icon' => $r->icon,
                    ])->values(),
                'mobility' => TrMobility::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => [
                        'id' => $r->slug, 'label' => $r->label, 'hint' => $r->hint,
                        'icon' => $r->icon, 'vehicle' => $r->vehicle,
                    ])->values(),
                'perks' => TrPerk::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['icon' => $r->icon, 'title' => $r->title, 'text' => $r->text])->values(),
                'related' => TrRelated::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['icon' => $r->icon, 'title' => $r->title, 'text' => $r->text, 'to' => $r->link ?: '#'])->values(),
                'faqs' => TrFaq::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['q' => $r->question, 'a' => $r->answer])->values(),
            ],
        ]);
    }

    private function settingsOut(?TrSetting $s): array
    {
        if (!$s) return [];
        return [
            'hero_chip' => $s->hero_chip, 'hero_title' => $s->hero_title,
            'hero_highlight' => $s->hero_highlight, 'hero_text' => $s->hero_text,
            'hero_image' => $this->fileUrl($s->hero_image),
            'hotline' => $s->hotline, 'hotline_link' => $s->hotline_link,
            'route_head' => $s->route_head, 'route_items' => $s->route_items ?: [],
            'services_label' => $s->services_label, 'services_title' => $s->services_title,
            'journey_label' => $s->journey_label, 'journey_title' => $s->journey_title,
            'cities_label' => $s->cities_label, 'cities_title' => $s->cities_title, 'cities_sub' => $s->cities_sub,
            'perks_label' => $s->perks_label, 'perks_title' => $s->perks_title,
            'book_label' => $s->book_label, 'book_title' => $s->book_title,
            'book_text' => $s->book_text, 'book_points' => $s->book_points ?: [],
            'faq_label' => $s->faq_label, 'faq_title' => $s->faq_title, 'faq_text' => $s->faq_text,
            'related_label' => $s->related_label, 'related_title' => $s->related_title,
            'cta_title' => $s->cta_title, 'cta_text' => $s->cta_text,
        ];
    }

    /* =====================================================
       ADMIN — GET /api/admin/transport   (shob kichu raw)
       ===================================================== */
    public function adminIndex()
    {
        $settings = TrSetting::firstOrCreate(['id' => 1]);

        $fleet = TrFleet::orderBy('sort_order')->get();

        return response()->json([
            'data' => [
                'settings' => $this->settingsAdmin($settings),
                'stats'    => TrStat::orderBy('sort_order')->get(),
                'services' => TrService::orderBy('sort_order')->get()
                    ->map(fn ($r) => tap($r, fn ($x) => $x->image_url = $this->fileUrl($x->image))),
                'journey'  => TrJourney::orderBy('sort_order')->get(),
                'cities'   => TrCity::orderBy('sort_order')->get(),
                'fleet'    => $fleet->map(fn ($r) => tap($r, fn ($x) => $x->image_url = $this->fileUrl($x->image))),
                'mobility' => TrMobility::orderBy('sort_order')->get(),
                'perks'    => TrPerk::orderBy('sort_order')->get(),
                'related'  => TrRelated::orderBy('sort_order')->get(),
                'faqs'     => TrFaq::orderBy('sort_order')->get(),
            ],
            'meta' => [
                'icons' => $this->icons,
                'fleet_options' => $fleet->map(fn ($f) => ['value' => $f->slug, 'label' => $f->name])->values(),
            ],
        ]);
    }

    private function settingsAdmin(TrSetting $s): array
    {
        $out = $s->toArray();
        $out['hero_image_url'] = $this->fileUrl($s->hero_image);
        return $out;
    }

    /* =====================================================
       ADMIN — PUT /api/admin/transport/settings
       ===================================================== */
    public function saveSettings(Request $request)
    {
        $s = TrSetting::firstOrCreate(['id' => 1]);

        $data = $request->validate([
            'hero_chip' => ['nullable', 'string', 'max:120'],
            'hero_title' => ['nullable', 'string', 'max:200'],
            'hero_highlight' => ['nullable', 'string', 'max:200'],
            'hero_text' => ['nullable', 'string', 'max:2000'],
            'hotline' => ['nullable', 'string', 'max:40'],
            'hotline_link' => ['nullable', 'string', 'max:120'],
            'route_head' => ['nullable', 'string', 'max:120'],
            'services_label' => ['nullable', 'string', 'max:120'],
            'services_title' => ['nullable', 'string', 'max:200'],
            'journey_label' => ['nullable', 'string', 'max:120'],
            'journey_title' => ['nullable', 'string', 'max:200'],
            'cities_label' => ['nullable', 'string', 'max:120'],
            'cities_title' => ['nullable', 'string', 'max:200'],
            'cities_sub' => ['nullable', 'string', 'max:300'],
            'perks_label' => ['nullable', 'string', 'max:120'],
            'perks_title' => ['nullable', 'string', 'max:200'],
            'book_label' => ['nullable', 'string', 'max:120'],
            'book_title' => ['nullable', 'string', 'max:200'],
            'book_text' => ['nullable', 'string', 'max:2000'],
            'faq_label' => ['nullable', 'string', 'max:120'],
            'faq_title' => ['nullable', 'string', 'max:200'],
            'faq_text' => ['nullable', 'string', 'max:500'],
            'related_label' => ['nullable', 'string', 'max:120'],
            'related_title' => ['nullable', 'string', 'max:200'],
            'cta_title' => ['nullable', 'string', 'max:200'],
            'cta_text' => ['nullable', 'string', 'max:500'],
            'hero_image' => ['nullable', 'image', 'max:4096'],
        ]);

        // json arrays
        $s->route_items = $this->routeItems($request->input('route_items'));
        $s->book_points = $this->arr($request->input('book_points'));

        // hero image
        if ($request->hasFile('hero_image')) {
            if ($s->hero_image) Storage::disk('public')->delete($s->hero_image);
            $s->hero_image = $request->file('hero_image')->store('tr-hero', 'public');
        }

        $s->fill($data)->save();

        return response()->json(['message' => 'Settings saved.', 'data' => $this->settingsAdmin($s)]);
    }

    /* route_items = [{icon,title,sub,time}] */
    private function routeItems($value): array
    {
        $raw = is_string($value) ? json_decode($value, true) : $value;
        if (!is_array($raw)) return [];
        $out = [];
        foreach ($raw as $it) {
            if (!is_array($it)) continue;
            $out[] = [
                'icon'  => (string) ($it['icon'] ?? 'pin'),
                'title' => (string) ($it['title'] ?? ''),
                'sub'   => (string) ($it['sub'] ?? ''),
                'time'  => (string) ($it['time'] ?? ''),
            ];
        }
        return $out;
    }

    /* =====================================================
       ADMIN CRUD — by type
       ===================================================== */
    public function store(Request $request, string $type)
    {
        [$model] = $this->modelFor($type);
        $data = $this->validated($request, $type, true);

        // slug
        if (in_array($type, ['services', 'fleet'])) {
            $nameField = $type === 'services' ? ($data['tab'] ?? $data['title'] ?? 'item') : ($data['name'] ?? 'item');
            $data['slug'] = $this->uniqueSlug($model, $nameField);
        }
        if ($type === 'mobility') {
            $data['slug'] = $this->uniqueSlug($model, $data['label'] ?? 'item');
        }

        $data = $this->withArrays($request, $type, $data);
        $data = $this->withImage($request, $type, $data, null);
        $data['sort_order'] = ($model::max('sort_order') ?? 0) + 1;

        $row = $model::create($data);
        return response()->json(['message' => 'Created.', 'data' => $this->out($type, $row)], 201);
    }

    public function update(Request $request, string $type, int $id)
    {
        [$model] = $this->modelFor($type);
        $row = $model::findOrFail($id);
        $data = $this->validated($request, $type, false);
        $data = $this->withArrays($request, $type, $data);
        $data = $this->withImage($request, $type, $data, $row);

        $row->fill($data)->save();
        return response()->json(['message' => 'Updated.', 'data' => $this->out($type, $row)]);
    }

    public function destroy(string $type, int $id)
    {
        [$model, $hasImage] = $this->modelFor($type);
        $row = $model::findOrFail($id);
        if ($hasImage && $row->image) Storage::disk('public')->delete($row->image);
        $row->delete();
        return response()->json(['message' => 'Deleted.']);
    }

    /* POST /api/admin/transport/{type}/reorder  body: { ids: [..] } */
    public function reorder(Request $request, string $type)
    {
        [$model] = $this->modelFor($type);
        $ids = $this->arr($request->input('ids'));
        foreach ($ids as $i => $id) {
            $model::where('id', (int) $id)->update(['sort_order' => $i]);
        }
        return response()->json(['message' => 'Reordered.']);
    }

    /* ---------- helpers ---------- */
    private function validated(Request $request, string $type, bool $isNew): array
    {
        $req = $isNew ? 'required' : 'sometimes|required';
        $rules = [
            'stats'    => ['value' => [$req, 'string', 'max:40'], 'label' => [$req, 'string', 'max:80']],
            'services' => [
                'icon' => ['nullable', 'string', 'max:40'], 'tab' => [$req, 'string', 'max:80'],
                'title' => [$req, 'string', 'max:200'], 'text' => ['nullable', 'string', 'max:2000'],
            ],
            'journey'  => ['icon' => ['nullable', 'string', 'max:40'], 'title' => [$req, 'string', 'max:120'], 'text' => ['nullable', 'string', 'max:500']],
            'cities'   => [
                'city' => [$req, 'string', 'max:120'], 'country' => ['nullable', 'string', 'max:80'],
                'flag' => ['nullable', 'string', 'max:16'], 'code' => ['nullable', 'string', 'max:8'],
                'airport' => ['nullable', 'string', 'max:150'], 'link' => ['nullable', 'string', 'max:150'],
            ],
            'fleet'    => [
                'name' => [$req, 'string', 'max:120'], 'seats' => ['nullable', 'string', 'max:60'],
                'bags' => ['nullable', 'string', 'max:60'], 'tag' => ['nullable', 'string', 'max:60'],
                'extra' => ['nullable', 'string', 'max:500'], 'icon' => ['nullable', 'string', 'max:40'],
            ],
            'mobility' => [
                'label' => [$req, 'string', 'max:80'], 'hint' => ['nullable', 'string', 'max:80'],
                'icon' => ['nullable', 'string', 'max:40'], 'vehicle' => ['nullable', 'string', 'max:60'],
            ],
            'perks'    => ['icon' => ['nullable', 'string', 'max:40'], 'title' => [$req, 'string', 'max:120'], 'text' => ['nullable', 'string', 'max:500']],
            'related'  => [
                'icon' => ['nullable', 'string', 'max:40'], 'title' => [$req, 'string', 'max:120'],
                'text' => ['nullable', 'string', 'max:200'], 'link' => ['nullable', 'string', 'max:150'],
            ],
            'faqs'     => ['question' => [$req, 'string', 'max:300'], 'answer' => ['nullable', 'string', 'max:2000']],
        ][$type];

        // image + is_active (optional, handled separately)
        if (in_array($type, ['services', 'fleet'])) {
            $rules['image'] = ['nullable', 'image', 'max:4096'];
        }
        $rules['is_active'] = ['nullable', 'boolean'];

        $data = $request->validate($rules);
        // normalize is_active ("true"/"1"/"0")
        if ($request->has('is_active')) {
            $data['is_active'] = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN);
        }
        unset($data['image']); // file handled in withImage
        return $data;
    }

    private function withArrays(Request $request, string $type, array $data): array
    {
        if ($type === 'services') $data['points'] = $this->arr($request->input('points'));
        if ($type === 'cities') $data['hospitals'] = $this->arr($request->input('hospitals'));
        return $data;
    }

    private function withImage(Request $request, string $type, array $data, $row): array
    {
        if (!in_array($type, ['services', 'fleet'])) return $data;
        if ($request->hasFile('image')) {
            if ($row && $row->image) Storage::disk('public')->delete($row->image);
            $data['image'] = $request->file('image')->store($this->diskFolder($type), 'public');
        }
        return $data;
    }

    private function out(string $type, $row): array
    {
        $arr = $row->toArray();
        if (in_array($type, ['services', 'fleet'])) {
            $arr['image_url'] = $this->fileUrl($row->image);
        }
        return $arr;
    }
}
