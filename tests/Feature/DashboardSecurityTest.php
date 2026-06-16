<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature;

use AnalyticsTool\AnalyticsTool;
use AnalyticsTool\Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;

class DashboardSecurityTest extends TestCase
{
    public function test_it_blocks_access_to_dashboard_by_default(): void
    {
        AnalyticsTool::auth(fn() => false);
        $response = $this->get('/analytics-tool');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_it_allows_access_when_authorized(): void
    {
        AnalyticsTool::auth(static function ($request) {
            return true;
        });

        $response = $this->get('/analytics-tool');

        $response->assertStatus(200);
    }
}
