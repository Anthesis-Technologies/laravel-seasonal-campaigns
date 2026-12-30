<?php

namespace Anthesis\SeasonalCampaigns\Tests\Feature;

use Anthesis\SeasonalCampaigns\Models\SeasonalCampaign;
use Anthesis\SeasonalCampaigns\Services\CampaignResolver;
use Anthesis\SeasonalCampaigns\Tests\TestCase;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

class SeasonalCampaignsTest extends TestCase
{
    public function test_resolver_returns_highest_priority_live_campaign(): void
    {
        SeasonalCampaign::create([
            'name' => 'Low Priority',
            'title' => 'Low',
            'is_active' => true,
            'priority' => 5,
            'target_routes' => ['*'],
        ]);

        SeasonalCampaign::create([
            'name' => 'High Priority',
            'title' => 'High',
            'is_active' => true,
            'priority' => 20,
            'target_routes' => ['*'],
        ]);

        $result = app(CampaignResolver::class)->resolveForRequest(Request::create('/'));

        $this->assertNotNull($result['campaign']);
        $this->assertSame('High Priority', $result['campaign']->name);
        $this->assertFalse($result['is_preview']);
    }

    public function test_resolver_supports_configurable_preview_gate(): void
    {
        $campaign = SeasonalCampaign::create([
            'name' => 'Draft Campaign',
            'title' => 'Draft',
            'is_active' => false,
        ]);

        config()->set('seasonal-campaigns.preview_gate', 'preview-campaigns');
        Gate::define('preview-campaigns', fn ($user) => $user->email === 'editor@example.com');

        $editor = new class extends User {
            public $email = 'editor@example.com';
        };

        $request = Request::create('/?preview_campaign=' . $campaign->id);
        $request->setUserResolver(fn () => $editor);

        $result = app(CampaignResolver::class)->resolveForRequest($request);

        $this->assertNotNull($result['campaign']);
        $this->assertSame($campaign->id, $result['campaign']->id);
        $this->assertTrue($result['is_preview']);
    }

    public function test_tracking_endpoint_increments_impressions_and_clicks(): void
    {
        $campaign = SeasonalCampaign::create([
            'name' => 'Tracked Campaign',
            'title' => 'Tracked',
            'is_active' => true,
        ]);

        $this->postJson(route('seasonal-campaigns.track', $campaign), ['event' => 'impression'])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->postJson(route('seasonal-campaigns.track', $campaign), ['event' => 'click'])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->postJson(route('seasonal-campaigns.track', $campaign), ['event' => 'unknown'])
            ->assertStatus(422);

        $campaign->refresh();
        $this->assertSame(1, $campaign->impressions_count);
        $this->assertSame(1, $campaign->clicks_count);
    }

    public function test_auto_inject_middleware_injects_widget_into_html_response(): void
    {
        SeasonalCampaign::create([
            'name' => 'Auto Inject',
            'title' => 'Auto Inject Title',
            'is_active' => true,
            'enable_modal' => true,
            'target_routes' => ['*'],
        ]);

        Route::middleware(['web', \Anthesis\SeasonalCampaigns\Http\Middleware\InjectSeasonalCampaign::class])
            ->get('/test-page', function () {
            return response('<html><body><h1>Hello</h1></body></html>', 200, [
                'Content-Type' => 'text/html',
            ]);
        });

        $response = $this->get('/test-page');

        $response->assertOk();
        $response->assertSee('Auto Inject Title', false);
        $response->assertSee('</body>', false);
    }
}
