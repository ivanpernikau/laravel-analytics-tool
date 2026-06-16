<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature\Storage;

use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Storage\DatabaseStorage;
use AnalyticsTool\Tests\TestCase;

class DatabaseStorageTest extends TestCase
{
    public function test_it_stores_single_metric(): void
    {
        $storage = new DatabaseStorage();
        $metric = new MetricData(MetricType::MEMORY_USAGE, 128.5, ['unit' => 'MB']);

        $storage->store($metric);

        $this->assertDatabaseHas('analytics_tool_metrics', [
            'type' => MetricType::MEMORY_USAGE->value,
            'value' => 128.5,
            'tags' => '{"unit":"MB"}',
        ]);
    }

    public function test_it_stores_batch_metrics(): void
    {
        $storage = new DatabaseStorage();
        $metrics = [
            new MetricData(MetricType::MEMORY_USAGE, 10),
            new MetricData(MetricType::DATABASE_QUERY, 20),
        ];

        $storage->storeBatch($metrics);

        $this->assertDatabaseCount('analytics_tool_metrics', 2);
    }
}
