<?php

declare(strict_types=1);

namespace AnalyticsTool\Collectors\Cache;

use AnalyticsTool\Contracts\CollectorInterface;
use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use Illuminate\Cache\Events\CacheHit;
use Illuminate\Cache\Events\CacheMissed;
use Illuminate\Cache\Events\KeyWritten;
use Illuminate\Support\Facades\Event;

class CacheCollector implements CollectorInterface
{
    /**
     * @param AnalyticsToolManager $manager
     */
    public function __construct(
        protected AnalyticsToolManager $manager
    ) {
    }

    public function register(): void
    {
        Event::listen(CacheHit::class, [$this, 'handleCacheHit']);
        Event::listen(CacheMissed::class, [$this, 'handleCacheMiss']);
        Event::listen(KeyWritten::class, [$this, 'handleKeyWritten']);
    }

    public function handleCacheHit(CacheHit $event): void
    {
        $this->collect($event, 'hit');
    }

    public function handleCacheMiss(CacheMissed $event): void
    {
        $this->collect($event, 'miss');
    }

    public function handleKeyWritten(KeyWritten $event): void
    {
        $this->collect($event, 'write');
    }

    protected function collect(CacheHit|CacheMissed|KeyWritten $event, string $operation): void
    {
        $this->manager->record(new MetricData(
            type: MetricType::CACHE_OPERATION,
            value: 1,
            tags: [
                'key' => $event->key,
                'operation' => $operation,
                'tags' => $event->tags ?? [],
            ]
        ));
    }
}
