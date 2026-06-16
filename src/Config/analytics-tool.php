<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AnalyticsTool Enabled
    |--------------------------------------------------------------------------
    */
    'enabled' => env('ANALYTICS_TOOL_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | AnalyticsTool Storage Driver
    |--------------------------------------------------------------------------
    |
    | Supported: "database", "redis", "null"
    |
    */
    'driver' => env('ANALYTICS_TOOL_DRIVER', 'database'),

    'drivers' => [
        'database' => [
            'connection' => env('DB_CONNECTION', 'mysql'),
            'table' => 'analytics_tool_metrics',
        ],
        'redis' => [
            'connection' => 'default',
            'key' => 'analytics-tool:metrics',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Collectors
    |--------------------------------------------------------------------------
    |
    | These classes will be registered to listen for application events.
    |
    */
    'collectors' => [
        \AnalyticsTool\Collectors\Database\DatabaseQueryCollector::class,
        \AnalyticsTool\Collectors\Requests\RequestDurationCollector::class,
        \AnalyticsTool\Collectors\Resources\MemoryUsageCollector::class,
        \AnalyticsTool\Collectors\Requests\HttpClientCollector::class,
        \AnalyticsTool\Collectors\Jobs\JobCollector::class,
        \AnalyticsTool\Collectors\Cache\CacheCollector::class,
    ],

    'slow_query_threshold' => env('ANALYTICS_TOOL_SLOW_QUERY_MS', 10),
    'slow_http_threshold' => env('ANALYTICS_TOOL_SLOW_HTTP_MS', 1000),
    'slow_request_threshold' => env('ANALYTICS_TOOL_SLOW_REQUEST_MS', 500),

    'path' => env('ANALYTICS_TOOL_PATH', 'analytics-tool'),


    /*
    |--------------------------------------------------------------------------
    | Data Masking
    |--------------------------------------------------------------------------
    |
    | Fields that should be masked when recording metrics.
    |
    */
    'masking' => [
        'fields' => [
            'password', 'token', 'secret', 'authorization', 'key', 'credential', 'api_key', 'pass'
        ],
    ],

    'middleware' => [
        'web',
        'analytics-tool.auth',
    ],

    /*
    |--------------------------------------------------------------------------
    | Log Integration
    |--------------------------------------------------------------------------
    |
    | When enabled, AnalyticsTool will automatically add the current trace-id to 
    | Laravel's log context.
    |
    */
    'log_integration' => [
        'enabled' => env('ANALYTICS_TOOL_LOG_INTEGRATION', true),
        'context_key' => 'analytics_tool_trace_id',
    ],
];
