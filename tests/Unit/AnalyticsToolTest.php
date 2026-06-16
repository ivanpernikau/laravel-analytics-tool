<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit;

use AnalyticsTool\AnalyticsTool;
use AnalyticsTool\Tests\TestCase;

class AnalyticsToolTest extends TestCase
{
    public function test_it_sets_auth_callback(): void
    {
        AnalyticsTool::auth(function ($request) {
            return true;
        });

        $this->assertTrue(AnalyticsTool::check(request()));
    }

    public function test_it_denies_access_when_callback_returns_false(): void
    {
        AnalyticsTool::auth(fn() => false);
        $this->assertFalse(AnalyticsTool::check(request()));
    }

    public function test_it_uses_local_env_check_when_no_callback_set(): void
    {
        $reflection = new \ReflectionClass(AnalyticsTool::class);
        $property = $reflection->getProperty('authCallback');
        $property->setAccessible(true);
        $property->setValue(null);

        $this->assertFalse(AnalyticsTool::check(request()));
    }
}
