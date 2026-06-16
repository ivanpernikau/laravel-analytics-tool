<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit;

use AnalyticsTool\Contracts\StorageInterface;
use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\Core\DataMasker;
use AnalyticsTool\Core\InsightEngine;
use AnalyticsTool\Core\Tracker;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Tests\TestCase;
use Mockery;
use Mockery\Expectation;

class AnalyticsToolManagerTest extends TestCase
{
    public function test_it_processes_and_filters_metrics(): void
    {
        /** @var StorageInterface&\Mockery\MockInterface $storage */
        $storage = Mockery::mock(StorageInterface::class);
        $masker = new DataMasker();
        $tracker = new Tracker();
        $insightEngine = new InsightEngine();

        $manager = new AnalyticsToolManager($storage, $insightEngine, $tracker, $masker);

        $metric = new MetricData(
            type: MetricType::DATABASE_QUERY,
            value: 200,
            tags: ['sql' => 'select * from users', 'slow' => true]
        );

        $manager->record($metric);

        /** @var Expectation $e */
        $e = $storage->shouldReceive('storeBatch');
        $e->once()->with(Mockery::on(function ($metrics) {
            return count($metrics) === 1 && $metrics[0]->traceId !== null;
        }));

        $manager->flush();
    }

    public function test_it_skips_recording_if_not_slow_and_no_insights(): void
    {
        /** @var StorageInterface&\Mockery\MockInterface $storage */
        $storage = Mockery::mock(StorageInterface::class);
        $manager = new AnalyticsToolManager($storage, new InsightEngine(), new Tracker(), new DataMasker());

        $metric = new MetricData(
            type: MetricType::DATABASE_QUERY,
            value: 1,
            tags: ['sql' => 'select 1', 'slow' => false]
        );

        $manager->record($metric);

        $storage->shouldNotReceive('storeBatch');

        $manager->flush();
    }
}
