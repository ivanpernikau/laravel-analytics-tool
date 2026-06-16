<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature\Collectors;

use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Contracts\Queue\Job;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Support\Facades\Event;
use Mockery;
use Mockery\Expectation;

class JobCollectorTest extends TestCase
{
    public function test_it_collects_processed_job_events(): void
    {
        $manager = app(AnalyticsToolManager::class);

        /** @var Job&\Mockery\MockInterface $job */
        $job = Mockery::mock(Job::class);
        /** @var Expectation $e */
        $e = $job->shouldReceive('resolveName');
        $e->andReturn('ProcessPodcast');
        /** @var Expectation $e */
        $e = $job->shouldReceive('getQueue');
        $e->andReturn('default');

        Event::dispatch(new JobProcessed('database', $job));

        $metrics = collect($manager->getMetrics());
        $jobMetrics = $metrics->filter(fn($m) => $m->type === MetricType::JOB_EXECUTION);

        $this->assertCount(1, $jobMetrics);
        $this->assertEquals('processed', $jobMetrics->first()->tags['status']);
        $this->assertEquals('ProcessPodcast', $jobMetrics->first()->tags['job']);
    }

    public function test_it_collects_failed_job_events(): void
    {
        $manager = app(AnalyticsToolManager::class);

        /** @var Job&\Mockery\MockInterface $job */
        $job = Mockery::mock(Job::class);
        /** @var Expectation $e */
        $e = $job->shouldReceive('resolveName');
        $e->andReturn('FailTask');
        /** @var Expectation $e */
        $e = $job->shouldReceive('getQueue');
        $e->andReturn('high');

        Event::dispatch(new JobFailed('database', $job, new \Exception('Oops')));

        $metrics = collect($manager->getMetrics());
        $jobMetrics = $metrics->filter(fn($m) => $m->type === MetricType::JOB_EXECUTION);

        $this->assertCount(1, $jobMetrics);
        $this->assertEquals('failed', $jobMetrics->first()->tags['status']);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
