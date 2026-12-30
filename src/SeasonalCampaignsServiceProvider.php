<?php

namespace Anthesis\SeasonalCampaigns;

use Anthesis\SeasonalCampaigns\Console\InstallCommand;
use Anthesis\SeasonalCampaigns\Http\Middleware\InjectSeasonalCampaign;
use Anthesis\SeasonalCampaigns\Services\CampaignResolver;
use Anthesis\SeasonalCampaigns\View\Components\SeasonalCampaignWidget;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SeasonalCampaignsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/seasonal-campaigns.php',
            'seasonal-campaigns'
        );

        $this->app->singleton(CampaignResolver::class, fn () => new CampaignResolver());
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'seasonal-campaigns');

        $this->registerRoutes();
        $this->registerMiddleware();
        $this->registerBladeIntegration();
        $this->registerPublishing();
    }

    protected function registerMiddleware(): void
    {
        $this->app->booted(function (): void {
            $this->app->make(Router::class)
                ->pushMiddlewareToGroup('web', InjectSeasonalCampaign::class);
        });
    }

    protected function registerRoutes(): void
    {
        Route::middleware(config('seasonal-campaigns.admin_middleware', ['web', 'auth', 'admin']))
            ->prefix(config('seasonal-campaigns.admin_prefix', 'admin'))
            ->name(config('seasonal-campaigns.admin_route_name_prefix', 'admin.seasonal-campaigns.'))
            ->group(__DIR__ . '/../routes/admin.php');

        Route::middleware(config('seasonal-campaigns.public_middleware', ['web']))
            ->prefix(config('seasonal-campaigns.public_prefix', 'seasonal-campaigns'))
            ->name('seasonal-campaigns.')
            ->group(__DIR__ . '/../routes/web.php');
    }

    protected function registerBladeIntegration(): void
    {
        Blade::component('seasonal-campaign', SeasonalCampaignWidget::class);

        Blade::directive('seasonalCampaign', function () {
            return "<?php echo app(\\Anthesis\\SeasonalCampaigns\\View\\Components\\SeasonalCampaignWidget::class)->render(); ?>";
        });
    }

    protected function registerPublishing(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__ . '/../config/seasonal-campaigns.php' => config_path('seasonal-campaigns.php'),
        ], 'seasonal-campaigns-config');

        $this->publishes([
            __DIR__ . '/../resources/assets' => public_path('vendor/seasonal-campaigns'),
        ], 'seasonal-campaigns-assets');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/seasonal-campaigns'),
        ], 'seasonal-campaigns-views');

        $this->commands([
            InstallCommand::class,
        ]);
    }
}
