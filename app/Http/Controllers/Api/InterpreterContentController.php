<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IcSetting;
use App\Models\IcLanguage;
use App\Models\IcHelp;
use App\Models\IcMode;
use App\Models\IcCity;
use App\Models\IcPromise;
use App\Models\IcFaq;
use App\Models\IcChat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InterpreterContentController extends Controller
{
    /* icon names (Interpreter.jsx paths keys) */
    private array $icons = [
        'lang', 'stetho', 'doc', 'lab', 'pill', 'bill', 'siren', 'users',
        'video', 'phone', 'shield', 'swap', 'check', 'arrow', 'plus', 'compass', 'car',
    ];

    private function modelFor(string $type): string
    {
        $map = [
            'languages' => IcLanguage::class,
            'helps'     => IcHelp::class,
            'modes'     => IcMode::class,
            'cities'    => IcCity::class,
            'promises'  => IcPromise::class,
            'faqs'      => IcFaq::class,
            'chat'      => IcChat::class,
        ];
        abort_unless(isset($map[$type]), 404, 'Unknown content type');
        return $map[$type];
    }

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

    /* =====================================================
       PUBLIC — GET /api/interpreter/content
       ===================================================== */
    public function content()
    {
        $s = IcSetting::find(1);

        return response()->json([
            'data' => [
                'settings' => $this->settingsOut($s),
                'languages' => IcLanguage::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['name' => $r->name, 'native' => $r->native, 'main' => (bool) $r->is_main])->values(),
                'helps' => IcHelp::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['icon' => $r->icon, 'title' => $r->title, 'text' => $r->text])->values(),
                'modes' => IcMode::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => [
                        'id' => $r->slug, 'icon' => $r->icon, 'title' => $r->title, 'text' => $r->text,
                        'price' => $r->price, 'unit' => $r->unit, 'points' => $r->points ?: [], 'popular' => (bool) $r->popular,
                    ])->values(),
                'cities' => IcCity::where('is_active', true)->orderBy('sort_order')->pluck('name')->values(),
                'promises' => IcPromise::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['value' => $r->value, 'label' => $r->label])->values(),
                'faqs' => IcFaq::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['q' => $r->question, 'a' => $r->answer])->values(),
                'chat' => IcChat::where('is_active', true)->orderBy('sort_order')->get()
                    ->map(fn ($r) => ['who' => $r->who, 'name' => $r->name, 'lang' => $r->lang, 'text' => $r->text])->values(),
            ],
        ]);
    }

    private function settingsOut(?IcSetting $s): array
    {
        if (!$s) return [];
        return [
            'hero_badge' => $s->hero_badge, 'hero_title' => $s->hero_title,
            'hero_highlight' => $s->hero_highlight, 'hero_text' => $s->hero_text,
            'contact_phone' => $s->contact_phone, 'contact_phone_link' => $s->contact_phone_link,
            'contact_whatsapp' => $s->contact_whatsapp,
            'chat_title' => $s->chat_title, 'chat_pair_left' => $s->chat_pair_left, 'chat_pair_right' => $s->chat_pair_right,
            'helps_eyebrow' => $s->helps_eyebrow, 'helps_title' => $s->helps_title, 'helps_text' => $s->helps_text,
            'lang_eyebrow' => $s->lang_eyebrow, 'lang_title' => $s->lang_title, 'lang_text' => $s->lang_text,
            'lang_points' => $s->lang_points ?: [],
            'book_eyebrow' => $s->book_eyebrow, 'book_title' => $s->book_title, 'book_text' => $s->book_text,
            'book_points' => $s->book_points ?: [],
        ];
    }

    /* =====================================================
       ADMIN — GET /api/admin/interpreter
       ===================================================== */
    public function adminIndex()
    {
        $settings = IcSetting::firstOrCreate(['id' => 1]);

        return response()->json([
            'data' => [
                'settings'  => $settings->toArray(),
                'languages' => IcLanguage::orderBy('sort_order')->get(),
                'helps'     => IcHelp::orderBy('sort_order')->get(),
                'modes'     => IcMode::orderBy('sort_order')->get(),
                'cities'    => IcCity::orderBy('sort_order')->get(),
                'promises'  => IcPromise::orderBy('sort_order')->get(),
                'faqs'      => IcFaq::orderBy('sort_order')->get(),
                'chat'      => IcChat::orderBy('sort_order')->get(),
            ],
            'meta' => [
                'icons' => $this->icons,
                'who_options' => [
                    ['value' => 'doctor', 'label' => 'Doctor'],
                    ['value' => 'interpreter', 'label' => 'Interpreter'],
                    ['value' => 'patient', 'label' => 'Patient'],
                ],
            ],
        ]);
    }

    /* =====================================================
       ADMIN — PUT /api/admin/interpreter/settings
       ===================================================== */
    public function saveSettings(Request $request)
    {
        $s = IcSetting::firstOrCreate(['id' => 1]);

        $data = $request->validate([
            'hero_badge' => ['nullable', 'string', 'max:120'],
            'hero_title' => ['nullable', 'string', 'max:200'],
            'hero_highlight' => ['nullable', 'string', 'max:200'],
            'hero_text' => ['nullable', 'string', 'max:2000'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_phone_link' => ['nullable', 'string', 'max:120'],
            'contact_whatsapp' => ['nullable', 'string', 'max:200'],
            'chat_title' => ['nullable', 'string', 'max:150'],
            'chat_pair_left' => ['nullable', 'string', 'max:20'],
            'chat_pair_right' => ['nullable', 'string', 'max:20'],
            'helps_eyebrow' => ['nullable', 'string', 'max:120'],
            'helps_title' => ['nullable', 'string', 'max:200'],
            'helps_text' => ['nullable', 'string', 'max:500'],
            'lang_eyebrow' => ['nullable', 'string', 'max:120'],
            'lang_title' => ['nullable', 'string', 'max:200'],
            'lang_text' => ['nullable', 'string', 'max:500'],
            'book_eyebrow' => ['nullable', 'string', 'max:120'],
            'book_title' => ['nullable', 'string', 'max:200'],
            'book_text' => ['nullable', 'string', 'max:1000'],
        ]);

        $s->lang_points = $this->arr($request->input('lang_points'));
        $s->book_points = $this->arr($request->input('book_points'));
        $s->fill($data)->save();

        return response()->json(['message' => 'Settings saved.', 'data' => $s]);
    }

    /* =====================================================
       ADMIN CRUD by type
       ===================================================== */
    public function store(Request $request, string $type)
    {
        $model = $this->modelFor($type);
        $data = $this->validated($request, $type, true);
        $data = $this->withArrays($request, $type, $data);

        if ($type === 'modes') {
            $data['slug'] = $this->uniqueSlug($model, $data['title'] ?? 'mode');
        }
        $data['sort_order'] = ($model::max('sort_order') ?? 0) + 1;

        $row = $model::create($data);
        return response()->json(['message' => 'Created.', 'data' => $row], 201);
    }

    public function update(Request $request, string $type, int $id)
    {
        $model = $this->modelFor($type);
        $row = $model::findOrFail($id);
        $data = $this->validated($request, $type, false);
        $data = $this->withArrays($request, $type, $data);

        $row->fill($data)->save();
        return response()->json(['message' => 'Updated.', 'data' => $row]);
    }

    public function destroy(string $type, int $id)
    {
        $model = $this->modelFor($type);
        $model::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted.']);
    }

    public function reorder(Request $request, string $type)
    {
        $model = $this->modelFor($type);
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
            'languages' => ['name' => [$req, 'string', 'max:80'], 'native' => ['nullable', 'string', 'max:80'], 'is_main' => ['nullable', 'boolean']],
            'helps'     => ['icon' => ['nullable', 'string', 'max:40'], 'title' => [$req, 'string', 'max:150'], 'text' => ['nullable', 'string', 'max:500']],
            'modes'     => [
                'icon' => ['nullable', 'string', 'max:40'], 'title' => [$req, 'string', 'max:120'],
                'text' => ['nullable', 'string', 'max:500'], 'price' => ['nullable', 'integer', 'min:0'],
                'unit' => ['nullable', 'string', 'max:60'], 'popular' => ['nullable', 'boolean'],
            ],
            'cities'    => ['name' => [$req, 'string', 'max:120']],
            'promises'  => ['value' => [$req, 'string', 'max:40'], 'label' => [$req, 'string', 'max:80']],
            'faqs'      => ['question' => [$req, 'string', 'max:300'], 'answer' => ['nullable', 'string', 'max:2000']],
            'chat'      => [
                'who' => ['nullable', 'string', 'in:doctor,interpreter,patient'],
                'name' => ['nullable', 'string', 'max:80'], 'lang' => ['nullable', 'string', 'max:40'],
                'text' => ['nullable', 'string', 'max:500'],
            ],
        ][$type];

        $rules['is_active'] = ['nullable', 'boolean'];

        $data = $request->validate($rules);
        foreach (['is_main', 'popular', 'is_active'] as $bool) {
            if ($request->has($bool)) $data[$bool] = filter_var($request->input($bool), FILTER_VALIDATE_BOOLEAN);
        }
        return $data;
    }

    private function withArrays(Request $request, string $type, array $data): array
    {
        if ($type === 'modes') $data['points'] = $this->arr($request->input('points'));
        return $data;
    }
}
