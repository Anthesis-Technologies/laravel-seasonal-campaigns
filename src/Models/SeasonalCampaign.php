<?php

namespace Anthesis\SeasonalCampaigns\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeasonalCampaign extends Model
{
    protected $table = 'seasonal_campaigns';

    protected $fillable = [
        'name',
        'slug',
        'theme_preset',
        'is_active',
        'starts_at',
        'ends_at',
        'priority',
        'target_routes',
        'frequency',
        'delay_ms',
        'enable_particles',
        'particle_type',
        'particle_count',
        'enable_header_decor',
        'enable_corner_lights',
        'enable_flyover',
        'enable_modal',
        'header_selector',
        'logo_selector',
        'flyover_image',
        'gift_image',
        'tossed_image',
        'primary_color',
        'accent_color',
        'badge_text',
        'title',
        'subtitle',
        'offers',
        'notice_guest',
        'notice_auth',
        'coupon_code',
        'guest_cta_text',
        'guest_cta_url',
        'auth_cta_text',
        'auth_cta_url',
        'dismiss_text',
        'impressions_count',
        'clicks_count',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'priority' => 'integer',
            'target_routes' => 'array',
            'delay_ms' => 'integer',
            'enable_particles' => 'boolean',
            'particle_count' => 'integer',
            'enable_header_decor' => 'boolean',
            'enable_corner_lights' => 'boolean',
            'enable_flyover' => 'boolean',
            'enable_modal' => 'boolean',
            'offers' => 'array',
            'impressions_count' => 'integer',
            'clicks_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $campaign): void {
            if (empty($campaign->slug)) {
                $campaign->slug = static::generateUniqueSlug($campaign->name);
            }
        });

        static::saved(function (): void {
            static::clearActiveCache();
        });

        static::deleted(function (): void {
            static::clearActiveCache();
        });
    }

    public static function clearActiveCache(): void
    {
        Cache::forget(config('seasonal-campaigns.cache_key', 'seasonal_campaigns.active_list'));
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'campaign';
        $slug = $base;
        $counter = 1;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function scopeLive(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(function (Builder $q) use ($now): void {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function (Builder $q) use ($now): void {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->orderByDesc('priority')
            ->orderByDesc('id');
    }

    public function statusLabel(): string
    {
        if (! $this->is_active) {
            return 'Inactive';
        }

        $now = now();
        if ($this->starts_at && $this->starts_at->gt($now)) {
            return 'Scheduled';
        }
        if ($this->ends_at && $this->ends_at->lt($now)) {
            return 'Expired';
        }

        return 'Live';
    }

    public function statusBadgeClass(): string
    {
        return match ($this->statusLabel()) {
            'Live' => 'bg-success',
            'Scheduled' => 'bg-info',
            'Expired' => 'bg-warning text-dark',
            default => 'bg-secondary',
        };
    }

    /**
     * Resolve an uploaded storage path, direct public path, URL, or preset fallback asset.
     */
    public function resolveMediaUrl(?string $storedPath, string $presetAssetKey): ?string
    {
        if (! empty($storedPath)) {
            if (Str::startsWith($storedPath, ['http://', 'https://', '//'])) {
                return $storedPath;
            }

            if (file_exists(public_path($storedPath))) {
                return asset($storedPath);
            }

            $disk = config('seasonal-campaigns.storage_disk', 'public');
            if (Storage::disk($disk)->exists($storedPath)) {
                return Storage::disk($disk)->url($storedPath);
            }

            return asset($storedPath);
        }

        $preset = config("seasonal-campaigns.presets.{$this->theme_preset}", []);
        $fallback = $preset[$presetAssetKey] ?? null;

        if (! $fallback) {
            return null;
        }

        if (file_exists(public_path($fallback))) {
            return asset($fallback);
        }

        // Graceful fallback to original frontend asset path if package assets weren't published yet
        $basename = basename($fallback);
        if (file_exists(public_path("frontend/images/{$basename}"))) {
            return asset("frontend/images/{$basename}");
        }

        return asset($fallback);
    }

    /**
     * Resolve either a Laravel route name (prefix `route:name` or plain route name) or a relative/absolute URL.
     */
    public function resolveTargetUrl(?string $value, string $fallback = '/'): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return url($fallback);
        }

        if (Str::startsWith($value, ['http://', 'https://', '/'])) {
            return url($value);
        }

        $routeName = Str::startsWith($value, 'route:') ? Str::after($value, 'route:') : $value;
        if (Route::has($routeName)) {
            return route($routeName);
        }

        return url($fallback);
    }

    /**
     * Build the frontend JSON payload consumed by the animation widget.
     */
    public function toFrontendPayload(?Authenticatable $user = null, bool $isPreview = false): array
    {
        $isAuthenticated = $user !== null;
        $offers = collect($this->offers ?? [])
            ->filter(fn ($item) => is_array($item) && ! empty($item['title']))
            ->values()
            ->all();

        $ctaText = $isAuthenticated
            ? ($this->auth_cta_text ?: $this->guest_cta_text ?: 'Shop Now')
            : ($this->guest_cta_text ?: 'Register Now to Unlock Offers');

        $ctaUrl = $isAuthenticated
            ? $this->resolveTargetUrl($this->auth_cta_url, '/')
            : $this->resolveTargetUrl($this->guest_cta_url, '/register');

        $noticeText = $isAuthenticated
            ? ($this->notice_auth ?: $this->notice_guest)
            : $this->notice_guest;

        $trackEndpoint = Route::has('seasonal-campaigns.track')
            ? route('seasonal-campaigns.track', ['campaign' => $this->id])
            : null;

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'preset' => $this->theme_preset,
            'is_preview' => $isPreview,
            'frequency' => $isPreview ? 'always' : ($this->frequency ?: 'once_per_session'),
            'delay_ms' => $isPreview ? 250 : max(0, (int) $this->delay_ms),
            'effects' => [
                'particles' => (bool) $this->enable_particles,
                'particle_type' => $this->particle_type ?: 'snow_crystals',
                'particle_count' => (int) ($this->particle_count ?: 85),
                'header_decor' => (bool) $this->enable_header_decor,
                'corner_lights' => (bool) $this->enable_corner_lights,
                'flyover' => (bool) $this->enable_flyover,
                'modal' => (bool) $this->enable_modal,
            ],
            'selectors' => [
                'header' => $this->header_selector ?: config('seasonal-campaigns.default_header_selector', '#header'),
                'logo' => $this->logo_selector ?: config('seasonal-campaigns.default_logo_selector', '#header .logo-header a'),
            ],
            'colors' => [
                'primary' => $this->primary_color ?: '#9e2a2b',
                'accent' => $this->accent_color ?: '#2d5f3f',
            ],
            'assets' => [
                'flyover' => $this->resolveMediaUrl($this->flyover_image, 'flyover_asset'),
                'gift' => $this->resolveMediaUrl($this->gift_image, 'gift_asset'),
                'tossed' => $this->resolveMediaUrl($this->tossed_image, 'tossed_asset'),
            ],
            'modal' => [
                'badge_text' => $this->badge_text,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'offers' => $offers,
                'notice' => $noticeText,
                'coupon_code' => $this->coupon_code,
                'cta_text' => $ctaText,
                'cta_url' => $ctaUrl,
                'dismiss_text' => $this->dismiss_text ?: 'Maybe later',
            ],
            'tracking' => [
                'enabled' => ! $isPreview && $trackEndpoint !== null,
                'url' => $trackEndpoint,
                'csrf_token' => csrf_token(),
            ],
        ];
    }
}
