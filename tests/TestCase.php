<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests;

use AnalyticsTool\AnalyticsToolServiceProvider;
use AnalyticsTool\Core\DataMasker;
use AnalyticsTool\Core\InsightEngine;
use AnalyticsTool\Core\Tracker;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            AnalyticsToolServiceProvider::class,
        ];
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../src/Database/Migrations');
    }

    protected function getEnvironmentSetUp($app): void
    {
        config()->set('database.default', 'testing');
        config()->set('analytics-tool.enabled', true);

        config()->set('database.redis.client', 'phpredis');
        config()->set('database.redis.default.host', 'redis');
        config()->set('analytics-tool.redis.host', 'redis');

        config()->set('analytics-tool.middleware', [
            'web',
            \AnalyticsTool\Http\Middleware\AnalyticsToolShieldMiddleware::class,
        ]);

        $app->singleton(Tracker::class, fn() => new Tracker());
        $app->singleton(DataMasker::class, fn() => new DataMasker());
        $app->singleton(InsightEngine::class, fn() => new InsightEngine());
    }
}
