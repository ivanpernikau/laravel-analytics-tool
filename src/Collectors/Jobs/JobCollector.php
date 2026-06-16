<?php

declare(strict_types=1);

namespace AnalyticsTool\Collectors\Jobs;

use AnalyticsTool\Contracts\CollectorInterface;
use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Support\Facades\Event;

class JobCollector implements CollectorInterface
{
    public function __construct(
        protected AnalyticsToolManager $manager
    ) {
    }

    /**
     * @return void
     */
    public function register(): void
    {
        Event::listen(JobProcessed::class, [$this, 'handleJobProcessed']);
        Event::listen(JobFailed::class, [$this, 'handleJobFailed']);
    }

    public function handleJobProcessed(JobProcessed $event): void
    {
        $this->collect($event, 'processed');
    }

    public function handleJobFailed(JobFailed $event): void
    {
        $this->collect($event, 'failed');
    }

    protected function collect(JobProcessed|JobFailed $event, string $status): void
    {
        // Many queue drivers don't provide duration directly in the event, 
        // we might need to store start time in JobProcessing.
        // For this showcase, we use basic info.
        
        $this->manager->record(new MetricData(
            type: MetricType::JOB_EXECUTION,
            value: 1, // Represents one execution
            tags: [
                'job' => $event->job->resolveName(),
                'connection' => $event->connectionName,
                'queue' => $event->job->getQueue(),
                'status' => $status,
            ]
        ));
    }
}
