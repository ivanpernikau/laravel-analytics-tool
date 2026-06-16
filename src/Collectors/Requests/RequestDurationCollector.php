<?php

declare(strict_types=1);

namespace AnalyticsTool\Collectors\Requests;

use AnalyticsTool\Contracts\CollectorInterface;
use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Event;

class RequestDurationCollector implements CollectorInterface
{
    public function __construct(
        protected AnalyticsToolManager $manager
    ) {
    }

    public function register(): void
    {
        Event::listen(RequestHandled::class, function (RequestHandled $event) {
            $this->collect($event);
        });
    }

    /**
     * @param RequestHandled $event
     * @return void
     */
    protected function collect(RequestHandled $event): void
    {
        $startTime = defined('LARAVEL_START') ? LARAVEL_START : microtime(true);
        $duration = (microtime(true) - $startTime) * 1000;

        $this->manager->record(new MetricData(
            type: MetricType::REQUEST_DURATION,
            value: $duration,
            tags: [
                'method' => $event->request->getMethod(),
                'path' => $event->request->getPathInfo(),
                'status' => $event->response->getStatusCode(),
                'slow' => $duration >= config('analytics-tool.slow_request_threshold', 500),
            ]
        ));
    }
}
