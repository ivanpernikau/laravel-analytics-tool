<?php

use AnalyticsTool\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('analytics-tool.path', 'analytics-tool'))
    ->middleware(['web', \AnalyticsTool\Http\Middleware\AnalyticsToolShieldMiddleware::class])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('analytics-tool.dashboard');
        Route::get('/api/metrics/{type}', [DashboardController::class, 'metrics'])->name('analytics-tool.api.metrics');
    });
