<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LgSetting;
use App\Models\LgCity;
use App\Models\LgTrust;
use App\Models\LgHelp;
use App\Models\LgDay;
use App\Models\LgGuide;
use App\Models\LgPlan;
use App\Models\LgFaq;
use App\Models\LgJourney;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LocalGuideContentController extends Controller
{
    /* Icon keys the frontend knows (for admin icon picker) */
    private array $icons = [
        'hospital', 'doc', 'pill', 'sim', 'food', 'map', 'pin', 'lang',
        'clock', 'sun', 'calendar', 'shield', 'heart', 'users', 'check',
        'arrow', 'plus', 'phone', 'compass', 'plane', 'bed', 'globe', 'star', 'passport',
    ];

    private function modelFor(string $type): string
    {
        $map = [
            'cities'  => LgCity::class,
            'journey' => LgJourney::class,
            'trust'   => LgTrust::class,
            'helps'   => LgHelp::class,
            'day'     => LgDay::class,
            'guides'  => LgGuide::class,
            'plans'   => LgPlan::class,
            'faqs'    => LgFaq::class,
        ];

        abort_unless(isset($map[$type]), 404, 'Unknown content type.');

        return $map[$type];
    }

    private function settings(): LgSetting
    {
        return LgSetting::firstOrCreate(['id' => 1]);
    }

    /* Decode JSON-string arrays coming from FormData / plain arrays */
    private function arr($value): array
    {
        if (is_array($value)) {
            return array_values(array_filter($value, fn ($v) => $v !== null && $v !== ''));
        }
        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return array_values(array_filter($decoded, fn ($v) => $v !== null && $v !== ''));
            }
        }
        return [];
    }

    private function fileUrl($path): ?string
    {
        if (!$path) {
            return null;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        return Storage::disk('public')->url($path);
    }

    /* =========================================================
       PUBLIC  ->  GET /api/local-guide/content
       ========================================================= */
    public function content()
    {
        $s = $this->settings();

        return response()->json([
            'data' => [
                'settings' => $this->settingsOut($s),
                'cities'   => LgCity::where('is_active', true)->orderBy('sort_order')->get()->map(function ($c) {
                    return ['city' => $c->name, 'country' => $c->country, 'flag' => $c->flag];
                }),
                'journey'  => LgJourney::where('is_active', true)->orderBy('sort_order')->get(['icon', 'label']),
                'trust'    => LgTrust::where('is_active', true)->orderBy('sort_order')->get(['value', 'label']),
                'helps'    => LgHelp::where('is_active', true)->orderBy('sort_order')->get(['icon', 'title', 'text']),
                'day'      => LgDay::where('is_active', true)->orderBy('sort_order')->get(['time', 'title', 'text']),
                'guides'   => LgGuide::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()->map(function ($g) {
                    return [
                        'id'        => $g->id,
                        'name'      => $g->name,
                        'city'      => $g->city,
                        'languages' => $g->languages ?: [],
                        'years'     => $g->years,
                        'rating'    => $g->rating,
                        'trips'     => $g->trips,
                        'focus'     => $g->focus,
                        'female'    => $g->female,
                    ];
                }),
                'plans' => LgPlan::where('is_active', true)->orderBy('sort_order')->get()->map(function ($p) {
                    return [
                        'name'    => $p->name,
                        'price'   => $p->price,
                        'unit'    => $p->unit,
                        'items'   => $p->items ?: [],
                        'icon'    => $p->icon,
                        'popular' => $p->popular,
                    ];
                }),
                'faqs' => LgFaq::where('is_active', true)->orderBy('sort_order')->get()->map(function ($f) {
                    return ['q' => $f->question, 'a' => $f->answer];
                }),
            ],
        ]);
    }

    private function settingsOut(LgSetting $s): array
    {
        return [
            'hero_badge'      => $s->hero_badge,
            'hero_title'      => $s->hero_title,
            'hero_highlight'  => $s->hero_highlight,
            'hero_text'       => $s->hero_text,
            'hero_image'      => $this->fileUrl($s->hero_image),
            'contact_phone'       => $s->contact_phone,
            'contact_phone_link'  => $s->contact_phone_link,
            'contact_whatsapp'    => $s->contact_whatsapp,
            'float_init'   => $s->float_init,
            'float_name'   => $s->float_name,
            'float_sub'    => $s->float_sub,
            'float_langs'  => $s->float_langs ?: [],
            'float_route'  => $s->float_route,
            'float_verified_title' => $s->float_verified_title,
            'float_verified_sub'   => $s->float_verified_sub,
            'journey_tag'  => $s->journey_tag,
            'dest_label'   => $s->dest_label,
            'helps_eyebrow' => $s->helps_eyebrow,
            'helps_title'   => $s->helps_title,
            'helps_text'    => $s->helps_text,
            'day_eyebrow' => $s->day_eyebrow,
            'day_title'   => $s->day_title,
            'day_text'    => $s->day_text,
            'day_image'   => $this->fileUrl($s->day_image),
            'day_note'    => $s->day_note,
            'guides_eyebrow' => $s->guides_eyebrow,
            'guides_title'   => $s->guides_title,
            'guides_text'    => $s->guides_text,
            'plans_eyebrow' => $s->plans_eyebrow,
            'plans_title'   => $s->plans_title,
            'plans_text'    => $s->plans_text,
            'book_eyebrow' => $s->book_eyebrow,
            'book_title'   => $s->book_title,
            'book_text'    => $s->book_text,
            'book_points'  => $s->book_points ?: [],
            'faq_eyebrow' => $s->faq_eyebrow,
            'faq_title'   => $s->faq_title,
        ];
    }

    /* =========================================================
       ADMIN  ->  GET /api/admin/local-guide
       ========================================================= */
    public function adminIndex()
    {
        $s = $this->settings();

        return response()->json([
            'data' => [
                'settings' => array_merge($this->settingsOut($s), [
                    'hero_image_raw' => $s->hero_image,
                    'day_image_raw'  => $s->day_image,
                ]),
                'cities'  => LgCity::orderBy('sort_order')->orderBy('id')->get(),
                'journey' => LgJourney::orderBy('sort_order')->orderBy('id')->get(),
                'trust'   => LgTrust::orderBy('sort_order')->orderBy('id')->get(),
                'helps'  => LgHelp::orderBy('sort_order')->orderBy('id')->get(),
                'day'    => LgDay::orderBy('sort_order')->orderBy('id')->get(),
                'guides' => LgGuide::orderBy('sort_order')->orderBy('id')->get(),
                'plans'  => LgPlan::orderBy('sort_order')->orderBy('id')->get(),
                'faqs'   => LgFaq::orderBy('sort_order')->orderBy('id')->get(),
                'meta'   => [
                    'icons'     => $this->icons,
                    'languages' => ['Bangla', 'English', 'Hindi', 'Tamil', 'Thai', 'Malay'],
                ],
            ],
        ]);
    }

    /* =========================================================
       ADMIN  ->  PUT /api/admin/local-guide/settings
       ========================================================= */
    public function saveSettings(Request $request)
    {
        $s = $this->settings();

        $data = $request->validate([
            'hero_badge'     => ['nullable', 'string', 'max:150'],
            'hero_title'     => ['nullable', 'string', 'max:255'],
            'hero_highlight' => ['nullable', 'string', 'max:255'],
            'hero_text'      => ['nullable', 'string', 'max:1000'],
            'contact_phone'      => ['nullable', 'string', 'max:60'],
            'contact_phone_link' => ['nullable', 'string', 'max:120'],
            'contact_whatsapp'   => ['nullable', 'string', 'max:200'],
            'float_init'  => ['nullable', 'string', 'max:6'],
            'float_name'  => ['nullable', 'string', 'max:120'],
            'float_sub'   => ['nullable', 'string', 'max:120'],
            'float_route' => ['nullable', 'string', 'max:120'],
            'float_verified_title' => ['nullable', 'string', 'max:120'],
            'float_verified_sub'   => ['nullable', 'string', 'max:120'],
            'journey_tag' => ['nullable', 'string', 'max:120'],
            'dest_label'  => ['nullable', 'string', 'max:120'],
            'helps_eyebrow' => ['nullable', 'string', 'max:120'],
            'helps_title'   => ['nullable', 'string', 'max:255'],
            'helps_text'    => ['nullable', 'string', 'max:1000'],
            'day_eyebrow' => ['nullable', 'string', 'max:120'],
            'day_title'   => ['nullable', 'string', 'max:255'],
            'day_text'    => ['nullable', 'string', 'max:1000'],
            'day_note'    => ['nullable', 'string', 'max:255'],
            'guides_eyebrow' => ['nullable', 'string', 'max:120'],
            'guides_title'   => ['nullable', 'string', 'max:255'],
            'guides_text'    => ['nullable', 'string', 'max:1000'],
            'plans_eyebrow' => ['nullable', 'string', 'max:120'],
            'plans_title'   => ['nullable', 'string', 'max:255'],
            'plans_text'    => ['nullable', 'string', 'max:1000'],
            'book_eyebrow' => ['nullable', 'string', 'max:120'],
            'book_title'   => ['nullable', 'string', 'max:255'],
            'book_text'    => ['nullable', 'string', 'max:1000'],
            'faq_eyebrow' => ['nullable', 'string', 'max:120'],
            'faq_title'   => ['nullable', 'string', 'max:255'],
            'hero_image'  => ['nullable', 'image', 'max:4096'],
            'day_image'   => ['nullable', 'image', 'max:4096'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'remove_day_image'  => ['nullable', 'boolean'],
        ]);

        $s->fill(collect($data)->except([
            'hero_image', 'day_image', 'remove_hero_image', 'remove_day_image',
        ])->toArray());

        $s->float_langs = $this->arr($request->input('float_langs'));
        $s->book_points = $this->arr($request->input('book_points'));

        // hero image
        if ($request->boolean('remove_hero_image') && $s->hero_image && !preg_match('#^https?://#i', $s->hero_image)) {
            Storage::disk('public')->delete($s->hero_image);
            $s->hero_image = null;
        }
        if ($request->hasFile('hero_image')) {
            if ($s->hero_image && !preg_match('#^https?://#i', $s->hero_image)) {
                Storage::disk('public')->delete($s->hero_image);
            }
            $s->hero_image = $request->file('hero_image')->store('lg', 'public');
        }

        // day image
        if ($request->boolean('remove_day_image') && $s->day_image && !preg_match('#^https?://#i', $s->day_image)) {
            Storage::disk('public')->delete($s->day_image);
            $s->day_image = null;
        }
        if ($request->hasFile('day_image')) {
            if ($s->day_image && !preg_match('#^https?://#i', $s->day_image)) {
                Storage::disk('public')->delete($s->day_image);
            }
            $s->day_image = $request->file('day_image')->store('lg', 'public');
        }

        $s->save();

        return response()->json(['message' => 'Settings saved.', 'data' => $this->settingsOut($s)]);
    }

    /* =========================================================
       ADMIN CRUD for list types
       ========================================================= */
    public function store(Request $request, string $type)
    {
        $model = $this->modelFor($type);
        $row = new $model();
        $row->fill($this->validated($request, $type, true));
        $row->sort_order = (int) ($model::max('sort_order') + 1);
        $row->is_active = $request->boolean('is_active', true);
        $row->save();

        return response()->json(['message' => 'Created.', 'data' => $row], 201);
    }

    public function update(Request $request, string $type, int $id)
    {
        $model = $this->modelFor($type);
        $row = $model::findOrFail($id);
        $row->fill($this->validated($request, $type, false));
        if ($request->has('is_active')) {
            $row->is_active = $request->boolean('is_active');
        }
        $row->save();

        return response()->json(['message' => 'Updated.', 'data' => $row]);
    }

    public function destroy(string $type, int $id)
    {
        $model = $this->modelFor($type);
        $row = $model::findOrFail($id);
        $row->delete();

        return response()->json(['message' => 'Deleted.']);
    }

    public function reorder(Request $request, string $type)
    {
        $model = $this->modelFor($type);
        $ids = $request->input('ids', []);
        if (is_string($ids)) {
            $ids = json_decode($ids, true) ?: [];
        }
        foreach (array_values($ids) as $i => $id) {
            $model::where('id', (int) $id)->update(['sort_order' => $i]);
        }

        return response()->json(['message' => 'Reordered.']);
    }

    /* ---------- per-type validation + array handling ---------- */
    private function validated(Request $request, string $type, bool $isNew): array
    {
        $req = $isNew ? 'required' : 'sometimes|required';

        switch ($type) {
            case 'cities':
                return $request->validate([
                    'name'    => [$req, 'string', 'max:120'],
                    'country' => ['nullable', 'string', 'max:120'],
                    'flag'    => ['nullable', 'string', 'max:16'],
                ]);

            case 'journey':
                return $request->validate([
                    'icon'  => ['nullable', Rule::in($this->icons)],
                    'label' => [$req, 'string', 'max:120'],
                ]);

            case 'trust':
                return $request->validate([
                    'value' => [$req, 'string', 'max:40'],
                    'label' => [$req, 'string', 'max:80'],
                ]);

            case 'helps':
                $data = $request->validate([
                    'icon'  => ['nullable', Rule::in($this->icons)],
                    'title' => [$req, 'string', 'max:150'],
                    'text'  => ['nullable', 'string', 'max:600'],
                ]);
                return $data;

            case 'day':
                return $request->validate([
                    'time'  => ['nullable', 'string', 'max:20'],
                    'title' => [$req, 'string', 'max:150'],
                    'text'  => ['nullable', 'string', 'max:600'],
                ]);

            case 'guides':
                $data = $request->validate([
                    'name'   => [$req, 'string', 'max:120'],
                    'city'   => ['nullable', 'string', 'max:120'],
                    'years'  => ['nullable', 'integer', 'min:0', 'max:60'],
                    'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
                    'trips'  => ['nullable', 'integer', 'min:0'],
                    'focus'  => ['nullable', 'string', 'max:255'],
                    'female' => ['nullable', 'boolean'],
                ]);
                $data['languages'] = $this->arr($request->input('languages'));
                $data['female'] = $request->boolean('female');
                return $data;

            case 'plans':
                $data = $request->validate([
                    'name'    => [$req, 'string', 'max:120'],
                    'price'   => ['nullable', 'integer', 'min:0'],
                    'unit'    => ['nullable', 'string', 'max:60'],
                    'icon'    => ['nullable', Rule::in($this->icons)],
                    'popular' => ['nullable', 'boolean'],
                ]);
                $data['items'] = $this->arr($request->input('items'));
                $data['popular'] = $request->boolean('popular');
                return $data;

            case 'faqs':
                return $request->validate([
                    'question' => [$req, 'string', 'max:255'],
                    'answer'   => ['nullable', 'string', 'max:2000'],
                ]);
        }

        return [];
    }
}
