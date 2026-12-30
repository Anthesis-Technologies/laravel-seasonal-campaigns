<?php

namespace Anthesis\SeasonalCampaigns\Http\Controllers;

use Anthesis\SeasonalCampaigns\Models\SeasonalCampaign;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TrackingController extends Controller
{
    public function track(Request $request, SeasonalCampaign $campaign): JsonResponse
    {
        $event = $request->input('event');

        if ($event === 'impression') {
            if ($request->hasSession()) {
                $impressed = $request->session()->get('sc_impressed', []);
                if (! in_array($campaign->id, $impressed, true)) {
                    $campaign->increment('impressions_count');
                    $request->session()->push('sc_impressed', $campaign->id);
                }
            } else {
                $campaign->increment('impressions_count');
            }
        } elseif ($event === 'click') {
            $campaign->increment('clicks_count');
        } else {
            return response()->json(['ok' => false, 'message' => 'Invalid event'], 422);
        }

        return response()->json(['ok' => true]);
    }
}
