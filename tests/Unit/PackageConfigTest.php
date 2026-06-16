<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit;

use AnalyticsTool\Tests\TestCase;
use Illuminate\Support\Facades\Config;

class PackageConfigTest extends TestCase
{
    public function test_config_values_are_accessible(): void
    {
        $config = Config::get('analytics-tool');

        $this->assertIsArray($config);
        $this->assertTrue($config['enabled']);
        $this->assertEquals('analytics-tool', $config['path']);

        $this->assertEquals('database', $config['driver']);
        $this->assertIsArray($config['drivers']);
        $this->assertIsArray($config['collectors']);
    }

    public function test_files_interpretation(): void
    {
        $basePath = realpath(__DIR__ . '/../../src');

        $this->assertIsArray(require $basePath . '/Config/analytics-tool.php');
        $this->assertIsObject(require $basePath . '/Database/Migrations/2026_04_01_000000_create_analytics_tool_metrics_table.php');

        if (file_exists($basePath . '/Routes/web.php')) {
            require $basePath . '/Routes/web.php';
        }

        $this->assertTrue(true);
    }
}
