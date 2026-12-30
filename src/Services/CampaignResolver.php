<?php

namespace Anthesis\SeasonalCampaigns\Services;

use Anthesis\SeasonalCampaigns\Models\SeasonalCampaign;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CampaignResolver
{
    /**
     * Resolve the single highest-priority campaign for the current request, or a requested admin preview.
     */
    public function resolveForRequest(Request $request): array
    {
        if (! Schema::hasTable('seasonal_campaigns')) {
            return ['campaign' => null, 'is_preview' => false];
        }

        // Allow authenticated admins to preview any campaign on the live storefront via ?preview_campaign={id}
        $previewId = $request->query('preview_campaign');
        if ($previewId && $this->canPreview($request)) {
            $preview = SeasonalCampaign::query()->find($previewId);
            if ($preview) {
                return ['campaign' => $preview, 'is_preview' => true];
            }
        }

        $campaigns = $this->getLiveCampaigns();
        foreach ($campaigns as $campaign) {
            if ($this->matchesRequest($campaign, $request)) {
                return ['campaign' => $campaign, 'is_preview' => false];
            }
        }

        return ['campaign' => null, 'is_preview' => false];
    }

    /**
     * Load live scheduled campaigns with caching.
     *
     * @return Collection<int, SeasonalCampaign>
     */
    protected function getLiveCampaigns(): Collection
    {
        $cacheKey = config('seasonal-campaigns.cache_key', 'seasonal_campaigns.active_list');
        $ttl = (int) config('seasonal-campaigns.cache_ttl_seconds', 300);

        return Cache::remember($cacheKey, $ttl, function () {
            return SeasonalCampaign::query()->live()->get();
        });
    }

    /**
     * Determine whether a campaign's target_routes list matches the current route or path.
     */
    protected function matchesRequest(SeasonalCampaign $campaign, Request $request): bool
    {
        $targets = collect($campaign->target_routes ?? [])
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->values();

        // Empty targets default to home page only for safety
        if ($targets->isEmpty()) {
            $targets = collect(['home', 'frontend.home']);
        }

        $routeName = $request->route()?->getName();
        $path = '/' . ltrim($request->path(), '/');

        foreach ($targets as $target) {
            if ($target === '*') {
                return true;
            }

            if ($routeName && Str::is($target, $routeName)) {
                return true;
            }

            if (Str::startsWith($target, '/')) {
                if ($target === $path || Str::is($target, $path)) {
                    return true;
                }
            } elseif ($target === 'home' && $path === '/') {
                return true;
            }
        }

        return false;
    }

    protected function canPreview(Request $request): bool
    {
        $user = $request->user();
        if (! $user) {
            return false;
        }

        $gate = config('seasonal-campaigns.preview_gate');
        if (is_string($gate) && $gate !== '') {
            return Gate::forUser($user)->allows($gate);
        }

        if (method_exists($user, 'isAdmin')) {
            return (bool) $user->isAdmin();
        }

        return ($user->role ?? null) === 'admin';
    }
}
