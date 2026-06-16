<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature\Console;

use AnalyticsTool\Contracts\StorageInterface;
use AnalyticsTool\DTO\Metrics\MetricData;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Testing\PendingCommand;

class PruneCommandTest extends TestCase
{
    public function test_it_prunes_old_metrics(): void
    {
        $storage = app(StorageInterface::class);
        $storage->store(new MetricData(MetricType::MEMORY_USAGE, 100));

        /** @var PendingCommand $command */
        $command = $this->artisan('analytics-tool:prune', ['--hours' => 1]);
        $command->expectsOutputToContain('Pruning metrics recorded before')
            ->expectsOutput('Metrics pruned successfully.')
            ->assertExitCode(0);
    }
}
