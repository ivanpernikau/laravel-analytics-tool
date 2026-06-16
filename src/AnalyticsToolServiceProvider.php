<?php

declare(strict_types=1);

namespace AnalyticsTool;

use AnalyticsTool\Console\Commands\InstallCommand;
use AnalyticsTool\Console\Commands\PruneCommand;
use AnalyticsTool\Contracts\StorageInterface;
use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\Core\DataMasker;
use AnalyticsTool\Core\InsightEngine;
use AnalyticsTool\Core\Tracker;
use AnalyticsTool\Http\Middleware\AnalyticsToolShieldMiddleware;
use AnalyticsTool\Insights\DatabaseInsight;
use AnalyticsTool\Storage\StorageManager;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\ServiceProvider;

class AnalyticsToolServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/Config/analytics-tool.php', 'analytics-tool');

        $this->app->singleton(Tracker::class);
        $this->app->singleton(DataMasker::class);

        $this->app->singleton(StorageManager::class);
        $this->app->singleton(StorageInterface::class, function ($app) {
            return $app->make(StorageManager::class);
        });

        $this->app->singleton(InsightEngine::class, function ($app) {
            return new InsightEngine([
                $app->make(DatabaseInsight::class),
            ]);
        });

        $this->app->singleton(AnalyticsToolManager::class);
    }

    /**
     * @throws BindingResolutionException
     */
    public function boot(): void
    {
        if (!config('analytics-tool.enabled')) {
            return;
        }

        /** @var \Illuminate\Routing\Router $router */
        $router = $this->app->make('router');
        $router->aliasMiddleware('analytics-tool.auth', AnalyticsToolShieldMiddleware::class);

        $this->registerResources();
        $this->integrateWithLogs();

        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
                PruneCommand::class,
            ]);
        }

        $this->app->terminating(function () {
            $this->app->make(AnalyticsToolManager::class)->flush();
        });

        $this->registerCollectors();
    }

    /**
     * Integrate with Laravel's logging system.
     */
    protected function integrateWithLogs(): void
    {
        if (!config('analytics-tool.log_integration.enabled', true)) {
            return;
        }

        $tracker = $this->app->make(Tracker::class);
        $key = config('analytics-tool.log_integration.context_key', 'analytics_tool_trace_id');

        /** @var \Illuminate\Log\LogManager $log */
        $log = $this->app->make('log');
        if (is_callable([$log, 'withContext'])) {
            $log->withContext([
                $key => $tracker->getTraceId(),
            ]);
        }
    }

    protected function registerResources(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/Config/analytics-tool.php' => config_path('analytics-tool.php'),
            ], 'analytics-tool-config');

            $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        }

        $this->loadViewsFrom(__DIR__.'/Resources/views', 'analytics-tool');
        $this->loadRoutesFrom(__DIR__.'/Routes/web.php');
    }

    /**
     * @throws BindingResolutionException
     */
    protected function registerCollectors(): void
    {
        $collectors = config('analytics-tool.collectors', []);

        foreach ($collectors as $collector) {
            $this->app->make($collector)->register();
        }
    }
}
