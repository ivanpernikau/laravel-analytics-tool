<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature\Storage;

use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Storage\RedisStorage;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Support\Facades\Redis;

class RedisStorageTest extends TestCase
{
    private RedisStorage $storage;

    protected function setUp(): void
    {
        parent::setUp();
        $this->storage = new RedisStorage();
        Redis::del('analytics-tool:metrics');
    }

    public function test_it_stores_and_retrieves_single_metric_in_redis(): void
    {
        $metric = new MetricData(
            type: MetricType::MEMORY_USAGE,
            value: 256.5,
            tags: ['host' => 'worker-1']
        );

        $this->storage->store($metric);

        $results = $this->storage->retrieve(MetricType::MEMORY_USAGE);

        $this->assertCount(1, $results);
        $this->assertEquals(256.5, $results->first()->value);
        $this->assertEquals('worker-1', $results->first()->tags['host']);
    }

    public function test_it_stores_batch_of_metrics_in_redis(): void
    {
        $metrics = [
            new MetricData(MetricType::DATABASE_QUERY, 1.2, ['sql' => 'select 1']),
            new MetricData(MetricType::DATABASE_QUERY, 2.5, ['sql' => 'select 2']),
        ];

        $this->storage->storeBatch($metrics);

        $results = $this->storage->retrieve(MetricType::DATABASE_QUERY);

        $this->assertCount(2, $results);
        $this->assertEquals(1.2, $results[0]->value);
        $this->assertEquals(2.5, $results[1]->value);
    }

    public function test_it_filters_metrics_by_type_on_retrieve(): void
    {
        $this->storage->store(new MetricData(MetricType::MEMORY_USAGE, 100));
        $this->storage->store(new MetricData(MetricType::DATABASE_QUERY, 50));

        $memoryResults = $this->storage->retrieve(MetricType::MEMORY_USAGE);
        $dbResults = $this->storage->retrieve(MetricType::DATABASE_QUERY);

        $this->assertCount(1, $memoryResults);
        $this->assertCount(1, $dbResults);
        $this->assertEquals(MetricType::MEMORY_USAGE, $memoryResults->first()->type);
    }

    public function test_it_prunes_metrics_in_redis(): void
    {
        $batch = [];
        for ($i = 0; $i < 10; $i++) {
            $batch[] = new MetricData(MetricType::MEMORY_USAGE, $i);
        }
        $this->storage->storeBatch($batch);

        $this->storage->prune(new \DateTime());

        $results = $this->storage->retrieve(MetricType::MEMORY_USAGE);

        $this->assertNotEmpty($results);
    }
}
