<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature;

use AnalyticsTool\AnalyticsTool;
use AnalyticsTool\Contracts\StorageInterface;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Tests\TestCase;

class ComprehensiveDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        AnalyticsTool::auth(static fn() => true);
    }

    public function test_it_renders_dashboard_with_all_metrics_populated(): void
    {
        $storage = app(StorageInterface::class);

        $storage->store(new MetricData(MetricType::DATABASE_QUERY, 100, ['slow' => true, 'sql' => 'SELECT * FROM users']));
        $storage->store(new MetricData(MetricType::INSIGHT, 10, ['insight' => 'Duplicate query', 'severity' => 'info', 'sql' => 'SELECT * FROM users']));
        $storage->store(new MetricData(MetricType::EXTERNAL_HTTP_REQUEST, 2000, ['slow' => true, 'method' => 'GET', 'url' => 'https://api.example.com']));
        $storage->store(new MetricData(MetricType::REQUEST_DURATION, 50, []));
        $storage->store(new MetricData(MetricType::MEMORY_USAGE, 128, []));
        $storage->store(new MetricData(MetricType::CACHE_OPERATION, 1, ['operation' => 'hit', 'key' => 'test']));
        $storage->store(new MetricData(MetricType::JOB_EXECUTION, 1, ['status' => 'processed']));

        $response = $this->get('/analytics-tool');

        $response->assertStatus(200);
        $response->assertViewHas('slowQueries');
        $response->assertViewHas('insights');
        $response->assertViewHas('slowHttp');
    }
}
