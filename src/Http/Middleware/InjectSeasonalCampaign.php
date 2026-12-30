<?php

namespace Anthesis\SeasonalCampaigns\Http\Middleware;

use Anthesis\SeasonalCampaigns\View\Components\SeasonalCampaignWidget;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class InjectSeasonalCampaign
{
    public function handle(Request $request, Closure $next): SymfonyResponse
    {
        /** @var SymfonyResponse $response */
        $response = $next($request);

        if (! config('seasonal-campaigns.auto_inject', true)) {
            return $response;
        }

        if (! $this->shouldInject($request, $response)) {
            return $response;
        }

        $content = $response->getContent();
        if ($content === false || $content === '') {
            return $response;
        }

        // Avoid double-injection if @seasonalCampaign is already placed manually in Blade
        if (str_contains($content, 'id="sc-campaign-root"') || str_contains($content, 'data-seasonal-campaign')) {
            return $response;
        }

        $bodyPos = strripos($content, '</body>');
        if ($bodyPos === false) {
            return $response;
        }

        $rendered = app(SeasonalCampaignWidget::class)->render();
        $html = $rendered instanceof View ? $rendered->render() : (string) $rendered;

        if ($html === '') {
            return $response;
        }

        $updated = substr_replace($content, $html . "\n</body>", $bodyPos, 7);
        $response->setContent($updated);

        return $response;
    }

    protected function shouldInject(Request $request, SymfonyResponse $response): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        $adminPrefix = trim((string) config('seasonal-campaigns.admin_prefix', 'admin'), '/');
        if ($adminPrefix !== '' && $request->is($adminPrefix, $adminPrefix . '/*')) {
            return false;
        }

        if (! $response instanceof Response || $response->getStatusCode() !== 200) {
            return false;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');

        return str_contains($contentType, 'text/html');
    }
}
