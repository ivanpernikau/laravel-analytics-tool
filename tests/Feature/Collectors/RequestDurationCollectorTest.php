<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature\Collectors;

use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

class RequestDurationCollectorTest extends TestCase
{
    public function test_it_records_request_duration(): void
    {
        config(['analytics-tool.slow_request_threshold' => 0]);
        $manager = app(AnalyticsToolManager::class);
        $request = Request::create('/test', 'GET');
        $response = new Response();

        Event::dispatch(new RequestHandled($request, $response));

        $manager->flush();

        $this->assertDatabaseHas('analytics_tool_metrics', [
            'type' => MetricType::REQUEST_DURATION->value,
        ]);

        $row = DB::table('analytics_tool_metrics')->first();
        assert($row !== null);
        /** @var object{tags: string} $row */
        $tags = json_decode($row->tags, true);

        $this->assertEquals('GET', $tags['method']);
        $this->assertEquals('/test', $tags['path']);
        $this->assertEquals(200, $tags['status']);
    }
}
