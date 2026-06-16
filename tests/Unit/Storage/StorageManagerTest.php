<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit\Storage;

use AnalyticsTool\Storage\StorageManager;
use AnalyticsTool\Tests\TestCase;

class StorageManagerTest extends TestCase
{
    public function test_it_can_create_all_drivers(): void
    {
        $manager = app(StorageManager::class);

        $this->assertInstanceOf(\AnalyticsTool\Storage\DatabaseStorage::class, $manager->driver('database'));
        $this->assertInstanceOf(\AnalyticsTool\Storage\RedisStorage::class, $manager->driver('redis'));
        $this->assertInstanceOf(\AnalyticsTool\Storage\NullStorage::class, $manager->driver('null'));
    }

    public function test_it_gets_default_driver(): void
    {
        $manager = app(StorageManager::class);
        $this->assertEquals('database', $manager->getDefaultDriver());
    }
}
