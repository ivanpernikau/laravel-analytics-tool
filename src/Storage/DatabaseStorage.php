<?php

declare(strict_types=1);

namespace AnalyticsTool\Storage;

use AnalyticsTool\Contracts\StorageInterface;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseStorage implements StorageInterface
{
    protected string $table;

    public function __construct()
    {
        $this->table = config('analytics-tool.database.table', 'analytics_tool_metrics');
    }

    public function store(MetricData $metric): void
    {
        DB::table($this->table)->insert($this->serialize($metric));
    }

    public function storeBatch(array $metrics): void
    {
        $data = array_map(fn(MetricData $m) => $this->serialize($m), $metrics);
        
        DB::table($this->table)->insert($data);
    }

    public function retrieve(MetricType $type, array $filters = []): Collection
    {
        return DB::table($this->table)
            ->where('type', $type->value)
            ->orderByDesc('created_at')
            ->limit(100)
            ->get()
            ->map(fn($item) => new MetricData(
                type: MetricType::from($item->type),
                value: (float) $item->value,
                tags: json_decode($item->tags, true) ?? [],
                traceId: $item->trace_id ?? null,
                timestamp: (float) strtotime($item->created_at)
            ));
    }

    public function prune(\DateTimeInterface $before): void
    {
        DB::table($this->table)
            ->where('created_at', '<', $before)
            ->delete();
    }

    /** @return array<string, mixed> */
    protected function serialize(MetricData $metric): array
    {
        return [
            'id' => (string) Str::uuid(),
            'trace_id' => $metric->traceId,
            'type' => $metric->type->value,
            'value' => $metric->value,
            'tags' => json_encode($metric->tags),
            'created_at' => date('Y-m-d H:i:s', (int) $metric->getTimestamp()),
        ];
    }
}
