<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/** Website er Events page er ekta event */
class Event extends Model
{
    public const TYPES = ['Health Camp', 'Seminar', 'Webinar', 'Hospital Visit', 'Workshop', 'Expo'];

    public const MODES = ['In-person', 'Online'];

    /** Admin list er tab */
    public const STATUSES = ['running', 'upcoming', 'past', 'hidden'];

    public const IMAGE_DIR = 'events';

    public const IMAGE_MAX_KB = 2048;

    public const AGENDA_MAX = 10;

    public const AGENDA_LENGTH = 150;

    /** Website e koyta event pathabo (notun theke purono) */
    public const PUBLIC_LIMIT = 60;

    public const CACHE_KEY = 'events.public';

    protected $table = 'events';

    protected $fillable = [
        'title', 'type', 'mode', 'start_at', 'end_at', 'location', 'city', 'description',
        'image', 'host', 'fee', 'seats', 'booked', 'attended', 'link', 'agenda', 'is_active', 'updated_by',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'agenda' => 'array',
        'is_active' => 'boolean',
        'seats' => 'integer',
        'booked' => 'integer',
        'attended' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(self::CACHE_KEY);
        });
        static::deleted(function (Event $event) {
            Cache::forget(self::CACHE_KEY);
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** running | upcoming | past | hidden */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        $now = now();
        if ($status === 'upcoming') {
            return $query->where('start_at', '>', $now);
        }
        if ($status === 'running') {
            return $query->where('start_at', '<=', $now)->where('end_at', '>=', $now);
        }
        if ($status === 'past') {
            return $query->where('end_at', '<', $now);
        }
        if ($status === 'hidden') {
            return $query->where('is_active', false);
        }

        return $query;
    }

    public function scopeSearch(Builder $query, string $q): Builder
    {
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';

        return $query->where(function (Builder $w) use ($like) {
            $w->where('title', 'like', $like)
                ->orWhere('location', 'like', $like)
                ->orWhere('city', 'like', $like)
                ->orWhere('host', 'like', $like);
        });
    }

    /** Ekhon kon obosthay */
    public function status(): string
    {
        $now = now();
        if ($now->lt($this->start_at)) {
            return 'upcoming';
        }
        if ($now->lte($this->end_at)) {
            return 'running';
        }

        return 'past';
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }
}
