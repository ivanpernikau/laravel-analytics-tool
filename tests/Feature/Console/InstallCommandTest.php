<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Feature\Console;

use AnalyticsTool\Tests\TestCase;
use Illuminate\Testing\PendingCommand;

class InstallCommandTest extends TestCase
{
    public function test_it_installs_the_package(): void
    {
        /** @var PendingCommand $command */
        $command = $this->artisan('analytics-tool:install');
        $command->expectsOutput('Installing AnalyticsTool...')
            ->expectsConfirmation('Do you want to run the migrations now?', 'no')
            ->expectsOutput('AnalyticsTool installed successfully.')
            ->assertExitCode(0);
    }
}
