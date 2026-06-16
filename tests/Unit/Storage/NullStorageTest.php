<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit\Storage;

use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Storage\NullStorage;
use AnalyticsTool\Tests\TestCase;

class NullStorageTest extends TestCase
{
    public function test_it_does_nothing_on_store(): void
    {
        $storage = new NullStorage();
        $metric = new MetricData(MetricType::MEMORY_USAGE, 100);

        $storage->store($metric);
        $storage->storeBatch([$metric]);
        $storage->prune(new \DateTime());

        $this->assertEmpty($storage->retrieve(MetricType::MEMORY_USAGE));
    }
}
