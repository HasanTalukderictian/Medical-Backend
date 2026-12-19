<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Website er setting (key / value).
 * SiteSetting::values()  -> ['site_name' => '...', ...] (cache theke)
 * SiteSetting::put([...]) -> save + cache clear
 */
class SiteSetting extends Model
{
    public const CACHE_KEY = 'site_settings';
    public const IMAGE_DIR = 'settings';

    /** Shob setting er key ar dhoron. Notun setting lagle ekhane add korun. */
    public const TEXT_KEYS = [
        'site_name', 'tagline', 'footer_text',
        'hotline', 'whatsapp', 'email', 'office_hours', 'address', 'map_url',
        'facebook_url', 'instagram_url', 'youtube_url', 'linkedin_url', 'x_url', 'tiktok_url',
        'notify_email',
    ];
    public const TOGGLE_KEYS = ['notify_new_query', 'notify_medicine_request', 'notify_urgent_only'];
    public const IMAGE_KEYS = ['logo', 'favicon'];

    /** Website e (login chara) dekhano jabe na */
    public const PRIVATE_KEYS = ['notify_email', 'notify_new_query', 'notify_medicine_request', 'notify_urgent_only'];

    protected $fillable = ['key', 'value'];

    public static function values(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget(self::CACHE_KEY);
    }

    /** API er jonno: text, toggle (true/false), chobi (url) */
    public static function forApi(bool $public = false): array
    {
        $v = static::values();
        $out = [];
        foreach (self::TEXT_KEYS as $k) {
            $out[$k] = isset($v[$k]) ? (string) $v[$k] : '';
        }
        foreach (self::TOGGLE_KEYS as $k) {
            $out[$k] = isset($v[$k]) && (string) $v[$k] === '1';
        }
        foreach (self::IMAGE_KEYS as $k) {
            $out[$k.'_url'] = ! empty($v[$k]) ? asset('storage/'.$v[$k]) : '';
        }
        if ($public) {
            foreach (self::PRIVATE_KEYS as $k) {
                unset($out[$k]);
            }
        }

        return $out;
    }
}
