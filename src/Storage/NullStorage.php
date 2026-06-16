<?php

declare(strict_types=1);

namespace AnalyticsTool\Storage;

use AnalyticsTool\Contracts\StorageInterface;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use Illuminate\Support\Collection;

class NullStorage implements StorageInterface
{
    public function store(MetricData $metric): void
    {
    }

    public function storeBatch(array $metrics): void
    {
    }

    public function retrieve(MetricType $type, array $filters = []): Collection
    {
        return collect();
    }

    public function prune(\DateTimeInterface $before): void
    {
    }
}
