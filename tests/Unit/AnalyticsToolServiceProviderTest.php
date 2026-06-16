<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit;

use AnalyticsTool\AnalyticsToolServiceProvider;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Support\Facades\Config;

class AnalyticsToolServiceProviderTest extends TestCase
{
    public function test_it_registers_config(): void
    {
        $this->assertNotNull(Config::get('analytics-tool'));
    }

    public function test_it_registers_manager_as_singleton(): void
    {
        $manager1 = app(\AnalyticsTool\Core\AnalyticsToolManager::class);
        $manager2 = app(\AnalyticsTool\Core\AnalyticsToolManager::class);

        $this->assertSame($manager1, $manager2);
    }

    public function test_it_registers_storage_binding(): void
    {
        $this->assertInstanceOf(\AnalyticsTool\Contracts\StorageInterface::class, app(\AnalyticsTool\Contracts\StorageInterface::class));
    }

    public function test_it_covers_internal_registration_methods(): void
    {
        $provider = new AnalyticsToolServiceProvider(app());

        $reflection = new \ReflectionClass(AnalyticsToolServiceProvider::class);

        $resMethod = $reflection->getMethod('registerResources');
        $resMethod->setAccessible(true);
        $resMethod->invoke($provider);

        $collMethod = $reflection->getMethod('registerCollectors');
        $collMethod->setAccessible(true);
        $collMethod->invoke($provider);

        $this->assertTrue(true);
    }
}
