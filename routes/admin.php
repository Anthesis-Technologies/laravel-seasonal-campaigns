<?php

use Anthesis\SeasonalCampaigns\Http\Controllers\Admin\SeasonalCampaignController;
use Illuminate\Support\Facades\Route;

Route::prefix('seasonal-campaigns')->group(function () {
    Route::get('/', [SeasonalCampaignController::class, 'index'])->name('index');
    Route::get('/create', [SeasonalCampaignController::class, 'create'])->name('create');
    Route::post('/', [SeasonalCampaignController::class, 'store'])->name('store');
    Route::get('/{campaign}/edit', [SeasonalCampaignController::class, 'edit'])->name('edit');
    Route::put('/{campaign}', [SeasonalCampaignController::class, 'update'])->name('update');
    Route::delete('/{campaign}', [SeasonalCampaignController::class, 'destroy'])->name('destroy');
    Route::patch('/{campaign}/toggle', [SeasonalCampaignController::class, 'toggleStatus'])->name('toggle');
    Route::post('/{campaign}/duplicate', [SeasonalCampaignController::class, 'duplicate'])->name('duplicate');
});
