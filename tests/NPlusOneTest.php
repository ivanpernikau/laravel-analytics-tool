<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests;

use AnalyticsTool\AnalyticsToolServiceProvider;
use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use Orchestra\Testbench\TestCase;

class NPlusOneTest extends TestCase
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
        ]);
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../src/Database/Migrations');
    }

    public function test_it_detects_n_plus_one_problem(): void
    {
        $manager = app(AnalyticsToolManager::class);
        $sql = 'select * from "comments" where "post_id" = ?';

        for ($i = 1; $i <= 5; $i++) {
            $manager->record(new MetricData(
                type: MetricType::DATABASE_QUERY,
                value: 2.5,
                tags: [
                    'sql' => $sql,
                    'bindings' => [$i],
                ],
            ));
        }

        $manager->flush();

        $this->assertDatabaseHas('analytics_tool_metrics', [
            'type' => 'database_query',
        ]);

        $recorded = $manager->getStorage()->retrieve(MetricType::DATABASE_QUERY);

        $nPlusOneInsights = $recorded->filter(function ($m) {
            return ($m->tags['insight'] ?? '') === 'Possible N+1 problem detected';
        });

        $this->assertCount(1, $nPlusOneInsights, 'Expected exactly one N+1 insight');
        $this->assertEquals('warning', $nPlusOneInsights->first()->tags['severity']);

        echo "Success: N+1 problem detected correctly and only once.\n";
    }
}
