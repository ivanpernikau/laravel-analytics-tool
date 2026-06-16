<?php

declare(strict_types=1);

namespace AnalyticsTool\Collectors\Database;

use AnalyticsTool\Contracts\CollectorInterface;
use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Event;

class DatabaseQueryCollector implements CollectorInterface
{
    /**
     * @param AnalyticsToolManager $manager
     */
    public function __construct(
        protected AnalyticsToolManager $manager
    ) {
    }

    /**
     * @return void
     */
    public function register(): void
    {
        Event::listen(QueryExecuted::class, function (QueryExecuted $event) {
            $this->collect($event);
        });
    }

    /**
     *
     * Always record queries to allow InsightEngine to analyze patterns (N+1, duplicates)
     * In production, we might want to sample this or only record if certain conditions are met
     * For this showcase, we record all to demonstrate the Insight Engine.
     *
     * @param QueryExecuted $event
     * @return void
     */
    protected function collect(QueryExecuted $event): void
    {
        $table = config('analytics-tool.drivers.database.table', 'analytics_tool_metrics');
        
        if (str_contains($event->sql, "`{$table}`") || str_contains($event->sql, $table)) {
            return;
        }

        $this->manager->record(new MetricData(
            type: MetricType::DATABASE_QUERY,
            value: $event->time,
            tags: [
                'sql' => $event->sql,
                'bindings' => $event->bindings,
                'connection' => $event->connectionName,
                'slow' => $event->time >= config('analytics-tool.slow_query_threshold', 10),
            ]
        ));
    }
}
