<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests;

use Illuminate\Contracts\Foundation\Application;

/**
 * Testbench bootstrapper: pins the local dev database to a persistent SQLite
 * file inside the package, resolved relative to the project root via
 * package_path(). This keeps testbench.yaml free of machine-specific absolute
 * paths while still working for both `testbench migrate` and `testbench serve`
 * (whose runtime base path otherwise points inside vendor/).
 */
class ConfigureSqliteDatabase
{
    public function bootstrap(Application $app): void
    {
        /** @var \Illuminate\Config\Repository $config */
        $config = $app->make('config');
        $config->set('database.default', 'sqlite');
        $config->set(
            'database.connections.sqlite.database',
            \Orchestra\Testbench\package_path('database/database.sqlite')
        );
    }
}
