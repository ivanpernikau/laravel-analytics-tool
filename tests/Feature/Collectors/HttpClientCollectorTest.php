<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature\Collectors;

use AnalyticsTool\Core\AnalyticsToolManager;
use AnalyticsTool\DTO\Metrics\MetricType;
use AnalyticsTool\Tests\TestCase;
use Illuminate\Http\Client\Events\ResponseReceived;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Event;
use Mockery;
use Mockery\Expectation;

class HttpClientCollectorTest extends TestCase
{
    public function test_it_collects_http_client_response_events(): void
    {
        $manager = app(AnalyticsToolManager::class);

        /** @var Request&\Mockery\MockInterface $request */
        $request = Mockery::mock(Request::class);
        /** @var Expectation $e */
        $e = $request->shouldReceive('method');
        $e->andReturn('POST');
        /** @var Expectation $e */
        $e = $request->shouldReceive('url');
        $e->andReturn('https://api.github.com/graphql');

        /** @var Response&\Mockery\MockInterface $response */
        $response = Mockery::mock(Response::class);
        /** @var Expectation $e */
        $e = $response->shouldReceive('status');
        $e->andReturn(200);
        /** @var Expectation $e */
        $e = $response->shouldReceive('handlerStats');
        $e->andReturn(['total_time' => 0.5]);

        Event::dispatch(new ResponseReceived($request, $response));

        $metrics = collect($manager->getMetrics());
        $httpMetrics = $metrics->filter(fn($m) => $m->type === MetricType::EXTERNAL_HTTP_REQUEST);

        $this->assertCount(1, $httpMetrics);
        $this->assertEquals(500, $httpMetrics->first()->value);
        $this->assertEquals('POST', $httpMetrics->first()->tags['method']);
        $this->assertEquals('https://api.github.com/graphql', $httpMetrics->first()->tags['url']);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
