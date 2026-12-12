<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TeamSetting extends Model
{
    /** Website er public data er cache key (Team er shob model eta muche) */
    public const CACHE_KEY = 'team.public';

    public const FIELDS = [
        'hero_chip', 'hero_title', 'hero_highlight', 'hero_title_end', 'hero_text',
        'members_label', 'offices_value', 'offices_label', 'support_value', 'support_label', 'mosaic_badge',
        'leaders_label', 'leaders_title',
        'people_label', 'people_title', 'people_text',
        'values_label', 'values_title', 'values_text',
    ];

    protected $fillable = [...self::FIELDS, 'updated_by'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** Default lekha (website er Team.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'hero_chip' => 'Our Team',
            'hero_title' => 'The people who',
            'hero_highlight' => 'walk with you',
            'hero_title_end' => 'on every step',
            'hero_text' => 'Coordinators, doctors, visa experts, and on-ground helpers in Bangladesh and abroad, all working together so you can focus on getting better.',
            'members_label' => 'Team members',
            'offices_value' => '5',
            'offices_label' => 'Offices & desks',
            'support_value' => '24/7',
            'support_label' => 'Support',
            'mosaic_badge' => 'Caring for patients like family',
            'leaders_label' => 'Leadership',
            'leaders_title' => 'Meet the people leading the way',
            'people_label' => 'Our People',
            'people_title' => 'The team behind every journey',
            'people_text' => 'Hover or focus a card to see languages and contact details.',
            'values_label' => 'How We Work',
            'values_title' => 'What every team member promises',
            'values_text' => 'Different roles, one shared promise: patients first, always.',
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
