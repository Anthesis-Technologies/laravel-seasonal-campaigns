<?php

namespace Anthesis\SeasonalCampaigns\Http\Controllers\Admin;

use Anthesis\SeasonalCampaigns\Models\SeasonalCampaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SeasonalCampaignController extends Controller
{
    public function index(Request $request): View
    {
        $query = SeasonalCampaign::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('coupon_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('theme_preset')) {
            $query->where('theme_preset', $request->string('theme_preset')->toString());
        }

        $campaigns = $query->orderByDesc('priority')->orderByDesc('id')->paginate(15)->withQueryString();
        $presets = config('seasonal-campaigns.presets', []);

        return view('seasonal-campaigns::admin.index', compact('campaigns', 'presets'));
    }

    public function create(): View
    {
        $presets = config('seasonal-campaigns.presets', []);
        $defaultPreset = $presets['christmas'] ?? [];

        $campaign = new SeasonalCampaign([
            'theme_preset' => 'christmas',
            'is_active' => false,
            'priority' => 10,
            'target_routes' => ['home', 'frontend.home'],
            'frequency' => 'once_per_session',
            'delay_ms' => 950,
            'enable_particles' => true,
            'particle_type' => $defaultPreset['particle_type'] ?? 'snow_crystals',
            'particle_count' => $defaultPreset['particle_count'] ?? 85,
            'enable_header_decor' => true,
            'enable_corner_lights' => true,
            'enable_flyover' => true,
            'enable_modal' => false,
            'header_selector' => config('seasonal-campaigns.default_header_selector', '#header'),
            'logo_selector' => config('seasonal-campaigns.default_logo_selector', '#header .logo-header a'),
            'primary_color' => $defaultPreset['primary_color'] ?? '#9e2a2b',
            'accent_color' => $defaultPreset['accent_color'] ?? '#2d5f3f',
            'badge_text' => $defaultPreset['badge_text'] ?? '🎁 Special Offer',
            'title' => $defaultPreset['title'] ?? 'Seasonal Gift Offers',
            'subtitle' => $defaultPreset['subtitle'] ?? 'Exclusive Rewards for Customers',
            'offers' => [
                ['title' => '5% OFF', 'subtitle' => 'On your order'],
                ['title' => '25% Less', 'subtitle' => 'On delivery fees'],
            ],
            'guest_cta_text' => 'Register Now to Unlock Offers',
            'guest_cta_url' => '/register',
            'auth_cta_text' => 'Shop Seasonal Collection',
            'auth_cta_url' => '/products',
            'dismiss_text' => 'Maybe later',
        ]);

        return view('seasonal-campaigns::admin.form', [
            'campaign' => $campaign,
            'presets' => $presets,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAndPrepare($request);
        $data['slug'] = SeasonalCampaign::generateUniqueSlug($data['name']);

        $campaign = SeasonalCampaign::create($data);

        return redirect()
            ->route(config('seasonal-campaigns.admin_route_name_prefix') . 'edit', $campaign)
            ->with('success', 'Seasonal campaign created successfully.');
    }

    public function edit(SeasonalCampaign $campaign): View
    {
        $presets = config('seasonal-campaigns.presets', []);

        return view('seasonal-campaigns::admin.form', [
            'campaign' => $campaign,
            'presets' => $presets,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, SeasonalCampaign $campaign): RedirectResponse
    {
        $data = $this->validateAndPrepare($request, $campaign);
        $campaign->update($data);

        return redirect()
            ->route(config('seasonal-campaigns.admin_route_name_prefix') . 'edit', $campaign)
            ->with('success', 'Seasonal campaign updated successfully.');
    }

    public function destroy(SeasonalCampaign $campaign): RedirectResponse
    {
        $this->deleteStoredMedia($campaign->flyover_image);
        $this->deleteStoredMedia($campaign->gift_image);
        $this->deleteStoredMedia($campaign->tossed_image);

        $campaign->delete();

        return redirect()
            ->route(config('seasonal-campaigns.admin_route_name_prefix') . 'index')
            ->with('success', 'Seasonal campaign deleted.');
    }

    public function toggleStatus(SeasonalCampaign $campaign): RedirectResponse
    {
        $campaign->update(['is_active' => ! $campaign->is_active]);

        $state = $campaign->is_active ? 'activated' : 'paused';

        return back()->with('success', "Campaign \"{$campaign->name}\" {$state}.");
    }

    public function duplicate(SeasonalCampaign $campaign): RedirectResponse
    {
        $copy = $campaign->replicate(['slug', 'impressions_count', 'clicks_count']);
        $copy->name = $campaign->name . ' (Copy)';
        $copy->slug = SeasonalCampaign::generateUniqueSlug($copy->name);
        $copy->is_active = false;
        $copy->impressions_count = 0;
        $copy->clicks_count = 0;
        $copy->save();

        return redirect()
            ->route(config('seasonal-campaigns.admin_route_name_prefix') . 'edit', $copy)
            ->with('success', 'Campaign duplicated as inactive draft.');
    }

    protected function validateAndPrepare(Request $request, ?SeasonalCampaign $existing = null): array
    {
        $presetKeys = implode(',', array_keys(config('seasonal-campaigns.presets', ['christmas' => []])));

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'theme_preset' => ['required', 'string', "in:{$presetKeys}"],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'priority' => ['required', 'integer', 'min:0', 'max:9999'],
            'target_routes_text' => ['nullable', 'string', 'max:1000'],
            'frequency' => ['required', 'in:always,once_per_session,once_per_day'],
            'delay_ms' => ['required', 'integer', 'min:0', 'max:15000'],
            'particle_type' => ['required', 'in:snow_crystals,snow_soft,hearts,petals,sparkles,confetti,none'],
            'particle_count' => ['required', 'integer', 'min:0', 'max:200'],
            'header_selector' => ['nullable', 'string', 'max:120'],
            'logo_selector' => ['nullable', 'string', 'max:120'],
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'badge_text' => ['nullable', 'string', 'max:150'],
            'title' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'offers' => ['nullable', 'array', 'max:6'],
            'offers.*.title' => ['nullable', 'string', 'max:80'],
            'offers.*.subtitle' => ['nullable', 'string', 'max:120'],
            'notice_guest' => ['nullable', 'string', 'max:500'],
            'notice_auth' => ['nullable', 'string', 'max:500'],
            'coupon_code' => ['nullable', 'string', 'max:60'],
            'guest_cta_text' => ['nullable', 'string', 'max:120'],
            'guest_cta_url' => ['nullable', 'string', 'max:255'],
            'auth_cta_text' => ['nullable', 'string', 'max:120'],
            'auth_cta_url' => ['nullable', 'string', 'max:255'],
            'dismiss_text' => ['nullable', 'string', 'max:80'],
            'flyover_image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:2048'],
            'gift_image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:2048'],
            'tossed_image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:2048'],
        ]);

        // Parse comma/newline-separated target routes
        $targetRoutes = collect(preg_split('/[\r\n,]+/', (string) ($validated['target_routes_text'] ?? '')))
            ->map(fn ($v) => trim($v))
            ->filter()
            ->values()
            ->all();

        // Filter out empty offer cards
        $offers = collect($validated['offers'] ?? [])
            ->map(fn ($row) => [
                'title' => trim((string) ($row['title'] ?? '')),
                'subtitle' => trim((string) ($row['subtitle'] ?? '')),
            ])
            ->filter(fn ($row) => $row['title'] !== '')
            ->values()
            ->all();

        $data = [
            'name' => $validated['name'],
            'theme_preset' => $validated['theme_preset'],
            'is_active' => $request->boolean('is_active'),
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'priority' => $validated['priority'],
            'target_routes' => $targetRoutes ?: ['home', 'frontend.home'],
            'frequency' => $validated['frequency'],
            'delay_ms' => $validated['delay_ms'],
            'enable_particles' => $request->boolean('enable_particles'),
            'particle_type' => $validated['particle_type'],
            'particle_count' => $validated['particle_count'],
            'enable_header_decor' => $request->boolean('enable_header_decor'),
            'enable_corner_lights' => $request->boolean('enable_corner_lights'),
            'enable_flyover' => $request->boolean('enable_flyover'),
            'enable_modal' => $request->boolean('enable_modal'),
            'header_selector' => $validated['header_selector'] ?? null,
            'logo_selector' => $validated['logo_selector'] ?? null,
            'primary_color' => $validated['primary_color'],
            'accent_color' => $validated['accent_color'],
            'badge_text' => $validated['badge_text'] ?? null,
            'title' => ! empty($validated['title']) ? $validated['title'] : $validated['name'],
            'subtitle' => $validated['subtitle'] ?? null,
            'offers' => $offers,
            'notice_guest' => $validated['notice_guest'] ?? null,
            'notice_auth' => $validated['notice_auth'] ?? null,
            'coupon_code' => $validated['coupon_code'] ?? null,
            'guest_cta_text' => $validated['guest_cta_text'] ?? null,
            'guest_cta_url' => $validated['guest_cta_url'] ?? null,
            'auth_cta_text' => $validated['auth_cta_text'] ?? null,
            'auth_cta_url' => $validated['auth_cta_url'] ?? null,
            'dismiss_text' => $validated['dismiss_text'] ?? 'Maybe later',
        ];

        foreach (['flyover_image', 'gift_image', 'tossed_image'] as $column) {
            $fileInput = "{$column}_file";
            $removeInput = "remove_{$column}";
            $currentPath = $existing?->{$column};

            if ($request->boolean($removeInput)) {
                $this->deleteStoredMedia($currentPath);
                $data[$column] = null;
            } elseif ($request->hasFile($fileInput)) {
                $this->deleteStoredMedia($currentPath);
                $disk = config('seasonal-campaigns.storage_disk', 'public');
                $dir = config('seasonal-campaigns.storage_directory', 'seasonal-campaigns');
                $data[$column] = $request->file($fileInput)->store($dir, $disk);
            }
        }

        return $data;
    }

    protected function deleteStoredMedia(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = config('seasonal-campaigns.storage_disk', 'public');
        $dir = config('seasonal-campaigns.storage_directory', 'seasonal-campaigns');

        // Only delete files managed inside our package upload directory
        if (str_starts_with($path, $dir . '/') && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
