<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit;

use AnalyticsTool\Core\InsightEngine;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Insights\DatabaseInsight;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Support\Collection;

class InsightEngineTest extends TestCase
{
    public function test_it_processes_metrics_through_all_insights(): void
    {
        $engine = new InsightEngine([
            new DatabaseInsight(),
        ]);

        $metrics = new Collection([
            new MetricData(
                type: MetricType::DATABASE_QUERY,
                value: 10,
                tags: ['sql' => 'SELECT * FROM users WHERE id = ?', 'bindings' => [1]]
            ),
            new MetricData(
                type: MetricType::DATABASE_QUERY,
                value: 15,
                tags: ['sql' => 'SELECT * FROM users WHERE id = ?', 'bindings' => [1]]
            ),
        ]);

        $result = $engine->analyze($metrics);

        $this->assertCount(3, $result);
    }

    public function test_it_works_with_no_insights(): void
    {
        $engine = new InsightEngine([]);
        $metrics = new Collection([new MetricData(MetricType::MEMORY_USAGE, 100)]);

        $result = $engine->analyze($metrics);

        $this->assertCount(1, $result);
        $this->assertEquals($metrics, $result);
    }
}
