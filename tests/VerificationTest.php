<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests;

use AnalyticsTool\AnalyticsToolServiceProvider;
use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use Orchestra\Testbench\TestCase;

class VerificationTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [AnalyticsToolServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app): void
    {
        /** @var \Illuminate\Config\Repository $config */
        $config = $app->make('config');
        $config->set('database.default', 'testing');
        $config->set('database.connections.testing', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../src/Database/Migrations');
    }

    public function test_it_records_metrics(): void
    {
        $manager = app(AnalyticsToolManager::class);

        $manager->record(new MetricData(
            type: MetricType::DATABASE_QUERY,
            value: 100,
            tags: [
                'sql' => 'select * from users',
                'slow' => true,
            ],
        ));

        $manager->flush();

        $this->assertDatabaseHas('analytics_tool_metrics', [
            'type' => 'database_query',
            'value' => 100,
        ]);

        echo "Success: Metric recorded and verified in DB.\n";
    }
}
