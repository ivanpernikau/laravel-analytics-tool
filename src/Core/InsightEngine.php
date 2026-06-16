<?php

declare(strict_types=1);

namespace AnalyticsTool\Core;

use AnalyticsTool\Contracts\InsightInterface;
use AnalyticsTool\DTO\Metrics\MetricData;
use Illuminate\Support\Collection;

class InsightEngine
{
    /** @var InsightInterface[] */
    protected array $insights = [];

    /** @param InsightInterface[] $insights */
    public function __construct(array $insights = [])
    {
        foreach ($insights as $insight) {
            $this->addInsight($insight);
        }
    }

    /**
     * @param InsightInterface $insight
     * @return void
     */
    public function addInsight(InsightInterface $insight): void
    {
        $this->insights[] = $insight;
    }

    /**
     * @param Collection<int, MetricData> $metrics
     * @return Collection<int, MetricData>
     */
    public function analyze(Collection $metrics): Collection
    {
        $results = $metrics;

        foreach ($this->insights as $insight) {
            $results = $insight->process($results);
        }

        return $results;
    }
}
