<?php

declare(strict_types=1);

namespace URLCV\GoogleAdsBudgetCalculator\Laravel;

use Illuminate\Support\ServiceProvider;

/**
 * Laravel service provider for the Google Ads Budget Calculator package.
 * Loads Blade views for the frontend Alpine.js tool.
 */
class GoogleAdsBudgetCalculatorServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'google-ads-budget-calculator');
    }
}
