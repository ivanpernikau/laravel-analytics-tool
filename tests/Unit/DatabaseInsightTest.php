<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit;

use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Insights\DatabaseInsight;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Support\Collection;

class DatabaseInsightTest extends TestCase
{
    private DatabaseInsight $insight;

    protected function setUp(): void
    {
        parent::setUp();
        $this->insight = new DatabaseInsight();
    }

    public function test_it_detects_duplicate_queries(): void
    {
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

        $result = $this->insight->process($metrics);

        $insights = $result->filter(fn(MetricData $m) => isset($m->tags['insight']) && $m->tags['insight'] === 'Duplicate query detected');

        $this->assertCount(1, $insights);
    }

    public function test_it_detects_n_plus_one_queries(): void
    {
        $metrics = new Collection();

        for ($i = 1; $i <= 5; $i++) {
            $metrics->push(new MetricData(
                type: MetricType::DATABASE_QUERY,
                value: 5,
                tags: ['sql' => 'SELECT * FROM posts WHERE user_id = ?', 'bindings' => [$i]]
            ));
        }

        $result = $this->insight->process($metrics);

        $insights = $result->filter(fn(MetricData $m) => isset($m->tags['insight']) && $m->tags['insight'] === 'Possible N+1 problem detected');

        $this->assertCount(1, $insights);
    }

    public function test_it_ignores_non_database_metrics(): void
    {
        $metrics = new Collection([
            new MetricData(
                type: MetricType::MEMORY_USAGE,
                value: 100,
                tags: []
            ),
        ]);

        $result = $this->insight->process($metrics);

        $this->assertCount(1, $result);
    }
}
