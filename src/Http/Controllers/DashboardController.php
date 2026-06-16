<?php

declare(strict_types=1);

namespace AnalyticsTool\Http\Controllers;

use AnalyticsTool\Contracts\StorageInterface;
use AnalyticsTool\DTO\Metrics\MetricType;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response;

class DashboardController extends Controller
{
    public function __construct(
        protected StorageInterface $storage
    ) {
    }

    public function index(): View
    {
        return view('analytics-tool::dashboard.index', [
            'slowQueries' => $this->storage->retrieve(MetricType::DATABASE_QUERY),
            'insights' => $this->storage->retrieve(MetricType::INSIGHT),
            'requests' => $this->storage->retrieve(MetricType::REQUEST_DURATION),
            'memory' => $this->storage->retrieve(MetricType::MEMORY_USAGE),
            'slowHttp' => $this->storage->retrieve(MetricType::EXTERNAL_HTTP_REQUEST),
            'cache' => $this->storage->retrieve(MetricType::CACHE_OPERATION),
            'jobs' => $this->storage->retrieve(MetricType::JOB_EXECUTION),
        ]);
    }

    public function metrics(string $type): JsonResponse
    {
        $metricType = MetricType::tryFrom($type);
        
        if (!$metricType) {
            return response()->json(['error' => 'Invalid metric type'], Response::HTTP_BAD_REQUEST);
        }
        
        return response()->json([
            'metrics' => $this->storage->retrieve($metricType),
        ]);
    }
}
