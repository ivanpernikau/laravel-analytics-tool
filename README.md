# Laravel AnalyticsTool

High-performance monitoring tool for Laravel applications. Collects database queries, HTTP requests, memory usage, cache operations, and jobs out-of-the-box. Includes a lightweight dashboard for real-time insights and log correlation.

## Features

- **Automated Collection**: Seamlessly monitors application events without manual instrumentation.
- **Smart Filtering**: Only stores critical or slow operations (DB queries > 10ms, HTTP requests > 500ms, External API > 1000ms by default).
- **Log Correlation**: Automatically injects a unique `trace_id` into Laravel's log context for end-to-end debugging.
- **Data Masking**: Automatically masks sensitive data (passwords, tokens, keys) in metric tags before storage.
- **Insights Engine**: Analyzes collected data (e.g., detecting N+1 queries) to provide actionable performance recommendations.
- **Modern Dashboard**: High-performance, lightweight UI built with Tailwind CSS for real-time monitoring.
- **Clean Architecture**: Built with extensibility in mind using DTOs, Contracts, and a modular Collector system.

## Requirements

- PHP 8.2+
- Laravel 10.x or 11.x

## Local Development

This package is not published on Packagist. It is developed and run locally using
[Orchestra Testbench](https://github.com/orchestral/testbench), which boots the package
inside a throwaway Laravel application.

### Prerequisites

The `testing` connection uses SQLite, so the PHP SQLite driver must be installed:

```bash
sudo apt-get install -y php8.2-sqlite3
php -m | grep sqlite
```

### Install dependencies

```bash
composer install
```

### Database

The local setup uses a persistent SQLite file at `database/database.sqlite`, wired up in
`testbench.yaml` via the `AnalyticsTool\Tests\ConfigureSqliteDatabase` bootstrapper (the
path is resolved from the project root, so it works on any machine).

Create the database file and run the migrations:

```bash
mkdir -p database && touch database/database.sqlite
vendor/bin/testbench migrate
```

### Run the dashboard

```bash
composer serve
```

The dashboard is then available at <http://127.0.0.1:8000/analytics-tool>.

### Tests

```bash
vendor/bin/phpunit
```

> The `RedisStorage` tests expect a Redis server reachable at host `redis`. Without one,
> those four tests will error; the rest of the suite runs against SQLite.

## Configuration

The package comes with a sensible default configuration. You can customize it in `config/analytics-tool.php`:

```php
return [
    'enabled' => env('ANALYTICS_TOOL_ENABLED', true),
    'driver' => env('ANALYTICS_TOOL_DRIVER', 'database'),
    
    // Thresholds (ms)
    'slow_query_threshold' => env('ANALYTICS_TOOL_SLOW_QUERY_MS', 10),
    'slow_http_threshold' => env('ANALYTICS_TOOL_SLOW_HTTP_MS', 1000),
    'slow_request_threshold' => env('ANALYTICS_TOOL_SLOW_REQUEST_MS', 500),

    // Log Integration
    'log_integration' => [
        'enabled' => true,
        'context_key' => 'analytics_tool_trace_id',
    ],

    // Sensitive Data Masking
    'masking' => [
        'fields' => ['password', 'token', 'secret', 'key', 'authorization'],
    ],
];
```

## Collectors

AnalyticsTool includes the following collectors by default:

- **Database**: Records slow SQL queries and detects patterns (N+1, duplicates).
- **App Requests**: Monitors incoming request duration and status codes.
- **External HTTP**: Tracks outgoing HTTP requests via Laravel's `Http` client.
- **Memory**: Monitors peak memory usage.
- **Jobs**: Tracks queue job execution (processed vs failed).
- **Cache**: Records cache efficiency (hit rate, writes, misses).



## Log Correlation

When `log_integration` is enabled, AnalyticsTool automatically adds the current `trace_id` to Laravel's log context. Any log entry created during the request will include this ID:

```php
Log::info('Order processed'); 
// Result in logs: [2026-04-01 12:00:00] local.INFO: Order processed {"analytics_tool_trace_id":"9c842797-..."}
```

This allows you to find all logs related to a specific slow request seen on the dashboard.

## Dashboard

Access the AnalyticsTool dashboard at `/analytics-tool` (default path) to view:
- **Slow App Responses**: Recent slow incoming requests.
- **Slow DB Queries**: Database performance bottlenecks.
- **Slow API Requests**: External service latency.
- **Performance Insights**: Automatic detection of N+1 and duplicate queries.
- **Resource Stats**: Real-time memory, cache, and queue activity.

Access the AnalyticsTool dashboard at `/analytics-tool` (default path) to view collected metrics and insights.

## Customization

### Adding a Custom Collector

Implement the `CollectorInterface` and register it in `config/analytics-tool.php`:

```php
namespace App\Collectors;

use AnalyticsTool\Contracts\CollectorInterface;use AnalyticsTool\Core\AnalyticsToolManager;

class CustomCollector implements CollectorInterface
{
    public function __construct(protected AnalyticsToolManager $manager) {}

    public function register(): void
    {
        // Listen for events and record metrics
    }
}
```

### Adding a Custom Insight

Implement the `InsightInterface` and register it in `AnalyticsToolServiceProvider`:

```php
namespace App\Insights;

use AnalyticsTool\Contracts\InsightInterface;use Illuminate\Support\Collection;

class CustomInsight implements InsightInterface
{
    public function check(Collection $metrics): Collection
    {
        // Analyze metrics and return processed collection
        return $metrics;
    }
}
```