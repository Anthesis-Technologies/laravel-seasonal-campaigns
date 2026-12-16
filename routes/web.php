<?php

use Anthesis\SeasonalCampaigns\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::post('/{campaign}/track', [TrackingController::class, 'track'])
    ->middleware('throttle:60,1')
    ->name('track');
