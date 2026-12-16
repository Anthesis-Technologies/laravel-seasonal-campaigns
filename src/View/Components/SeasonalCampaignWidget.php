<?php

namespace Anthesis\SeasonalCampaigns\View\Components;

use Anthesis\SeasonalCampaigns\Services\CampaignResolver;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SeasonalCampaignWidget extends Component
{
    public function __construct(protected CampaignResolver $resolver)
    {
    }

    public function render(): View|string
    {
        $request = request();
        $result = $this->resolver->resolveForRequest($request);
        $campaign = $result['campaign'];

        if (! $campaign) {
            return '';
        }

        $payload = $campaign->toFrontendPayload($request->user(), $result['is_preview']);

        return view('seasonal-campaigns::frontend.widget', [
            'campaign' => $campaign,
            'payload' => $payload,
        ]);
    }
}
