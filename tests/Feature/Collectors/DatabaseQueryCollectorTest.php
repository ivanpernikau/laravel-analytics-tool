<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature\Collectors;

use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\Core\Tracker;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

class DatabaseQueryCollectorTest extends TestCase
{
    public function test_it_records_slow_query_with_trace_id(): void
    {
        config()->set('analytics-tool.slow_query_threshold', 10);

        $tracker = app(Tracker::class);
        $tracker->setTraceId('test-session-id');

        $manager = app(AnalyticsToolManager::class);

        Event::dispatch(new QueryExecuted(
            'select * from users',
            [],
            25.5,
            DB::connection()
        ));

        $manager->flush();

        $this->assertDatabaseHas('analytics_tool_metrics', [
            'type' => MetricType::DATABASE_QUERY->value,
            'value' => 25.5,
        ]);
    }
}
