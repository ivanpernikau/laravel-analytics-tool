<?php

declare(strict_types=1);

namespace AnalyticsTool\Collectors\Requests;

use AnalyticsTool\Contracts\CollectorInterface;
use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use Illuminate\Http\Client\Events\ResponseReceived;
use Illuminate\Support\Facades\Event;

class HttpClientCollector implements CollectorInterface
{
    public function __construct(
        protected AnalyticsToolManager $manager
    ) {
    }

    public function register(): void
    {
        Event::listen(ResponseReceived::class, [$this, 'handleResponseReceived']);
    }

    /**
     * @param ResponseReceived $event
     * @return void
     */
    public function handleResponseReceived(ResponseReceived $event): void
    {
        $this->collect($event);
    }

    /**
     * @param ResponseReceived $event
     * @return void
     */
    protected function collect(ResponseReceived $event): void
    {
        $duration = $event->response->handlerStats()['total_time'] ?? 0;
        $durationMs = $duration * 1000;

        $this->manager->record(new MetricData(
            type: MetricType::EXTERNAL_HTTP_REQUEST,
            value: $durationMs,
            tags: [
                'method' => $event->request->method(),
                'url' => $event->request->url(),
                'status' => $event->response->status(),
                'slow' => $durationMs > config('analytics-tool.slow_http_threshold'),
            ]
        ));
    }
}
