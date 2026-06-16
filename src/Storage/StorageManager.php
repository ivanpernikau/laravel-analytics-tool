<?php

declare(strict_types=1);

namespace AnalyticsTool\Storage;

use AnalyticsTool\Contracts\StorageInterface;
use Illuminate\Support\Manager;

class StorageManager extends Manager implements StorageInterface
{
    public function getDefaultDriver(): string
    {
        return $this->config->get('analytics-tool.driver', 'database');
    }

    protected function createDatabaseDriver(): DatabaseStorage
    {
        return $this->container->make(DatabaseStorage::class);
    }

    protected function createRedisDriver(): RedisStorage
    {
        return $this->container->make(RedisStorage::class);
    }

    protected function createNullDriver(): NullStorage
    {
        return new NullStorage();
    }

    /**
     * @param \AnalyticsTool\DTO\Metrics\MetricData $metric
     */
    public function store($metric): void
    {
        $this->driver()->store($metric);
    }

    /** @param array<int, \AnalyticsTool\DTO\Metrics\MetricData> $metrics */
    public function storeBatch(array $metrics): void
    {
        $this->driver()->storeBatch($metrics);
    }

    /**
     * @param array<string, mixed> $filters
     * @return \Illuminate\Support\Collection<int, \AnalyticsTool\DTO\Metrics\MetricData>
     */
    public function retrieve(\AnalyticsTool\DTO\Metrics\MetricType $type, array $filters = []): \Illuminate\Support\Collection
    {
        return $this->driver()->retrieve($type, $filters);
    }

    /**
     * @param \DateTimeInterface $before
     */
    public function prune(\DateTimeInterface $before): void
    {
        $this->driver()->prune($before);
    }
}
