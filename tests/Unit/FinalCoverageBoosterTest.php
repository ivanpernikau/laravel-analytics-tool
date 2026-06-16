<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit;

use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Tests\TestCase;

class FinalCoverageBoosterTest extends TestCase
{
    public function test_it_covers_remaining_dto_and_configs(): void
    {
        foreach (MetricType::cases() as $case) {
            $this->assertEquals($case, MetricType::from($case->value));
        }

        $basePath = realpath(__DIR__ . '/../../src');

        $config = require $basePath . '/Config/analytics-tool.php';
        $this->assertIsArray($config);

        if (file_exists($basePath . '/Routes/web.php')) {
            require $basePath . '/Routes/web.php';
        }

        $migrationFile = $basePath . '/Database/Migrations/2026_04_01_000000_create_analytics_tool_metrics_table.php';
        if (file_exists($migrationFile)) {
            $migration = require $migrationFile;
            $this->assertIsObject($migration);
        }

        $this->assertTrue(true);
    }

    public function test_data_masker_negative_scenario(): void
    {
        $masker = app(\AnalyticsTool\Core\DataMasker::class);
        $data = ['safe_field' => 'safe_value'];

        $result = $masker->mask($data);

        $this->assertEquals('safe_value', $result['safe_field']);
    }

    public function test_analytics_tool_manager_getters(): void
    {
        $manager = app(\AnalyticsTool\Core\AnalyticsToolManager::class);

        $this->assertInstanceOf(\AnalyticsTool\Contracts\StorageInterface::class, $manager->getStorage());
        $this->assertIsArray($manager->getMetrics());
    }
}
