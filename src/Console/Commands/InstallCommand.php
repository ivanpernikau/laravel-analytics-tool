<?php

declare(strict_types=1);

namespace AnalyticsTool\Console\Commands;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'analytics-tool:install';

    protected $description = 'Install the AnalyticsTool Monitoring package';

    /**
     * @return void
     */
    public function handle(): void
    {
        $this->info('Installing AnalyticsTool...');

        $this->publishConfiguration();
        $this->runMigrations();

        $this->info('AnalyticsTool installed successfully.');
        $this->info('You can access the dashboard at: ' . config('analytics-tool.path', 'analytics-tool'));
    }

    /**
     * @return void
     */
    protected function publishConfiguration(): void
    {
        $this->call('vendor:publish', [
            '--tag' => 'analytics-tool-config',
        ]);
    }

    /**
     * @return void
     */
    protected function runMigrations(): void
    {
        if ($this->confirm('Do you want to run the migrations now?')) {
            $this->call('migrate');
        }
    }
}
