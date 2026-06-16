<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit;

use AnalyticsTool\AnalyticsToolServiceProvider;
use AnalyticsTool\Core\Tracker;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Support\Facades\Config;
use Mockery;
use Mockery\Expectation;

class LogIntegrationTest extends TestCase
{
    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        Config::set('analytics-tool.log_integration.enabled', true);
        Config::set('analytics-tool.log_integration.context_key', 'test_trace_id');
    }

    public function test_it_integrates_with_logs_when_enabled(): void
    {
        $tracker = app(Tracker::class);
        $traceId = $tracker->getTraceId();
        $key = Config::get('analytics-tool.log_integration.context_key');

        $logMock = Mockery::mock('Illuminate\Log\LogManager');
        /** @var Expectation $e */
        $e = $logMock->shouldReceive('withContext');
        $e->once()->with([$key => $traceId]);
        /** @var Expectation $e */
        $e = $logMock->shouldReceive('withContext');
        $e->andReturnSelf();

        $this->app->instance('log', $logMock);

        $provider = new AnalyticsToolServiceProvider($this->app);
        $reflection = new \ReflectionClass(AnalyticsToolServiceProvider::class);
        $method = $reflection->getMethod('integrateWithLogs');
        $method->setAccessible(true);
        $method->invoke($provider);
    }

    public function test_it_does_not_integrate_when_disabled(): void
    {
        Config::set('analytics-tool.log_integration.enabled', false);

        $logMock = Mockery::mock('Illuminate\Log\LogManager[withContext]', [app()]);
        /** @var Expectation $e */
        $e = $logMock->shouldReceive('withContext');
        $e->never();

        $this->app->instance('log', $logMock);

        $provider = new AnalyticsToolServiceProvider($this->app);
        $reflection = new \ReflectionClass(AnalyticsToolServiceProvider::class);
        $method = $reflection->getMethod('integrateWithLogs');
        $method->setAccessible(true);
        $method->invoke($provider);
    }

    public function test_it_respects_custom_context_key(): void
    {
        $customKey = 'custom_analytics_tool_id';
        Config::set('analytics-tool.log_integration.context_key', $customKey);

        $tracker = app(Tracker::class);
        $traceId = $tracker->getTraceId();

        $logMock = Mockery::mock('Illuminate\Log\LogManager[withContext]', [app()]);
        /** @var Expectation $e */
        $e = $logMock->shouldReceive('withContext');
        $e->once()->with([$customKey => $traceId]);

        $this->app->instance('log', $logMock);

        $provider = new AnalyticsToolServiceProvider($this->app);
        $reflection = new \ReflectionClass(AnalyticsToolServiceProvider::class);
        $method = $reflection->getMethod('integrateWithLogs');
        $method->setAccessible(true);
        $method->invoke($provider);
    }
}
