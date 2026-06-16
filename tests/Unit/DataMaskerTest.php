<?php

declare(strict_types=1);

namespace AnalyticsTool\Tests\Unit;

use AnalyticsTool\Core\DataMasker;
use AnalyticsTool\Tests\TestCase;

class DataMaskerTest extends TestCase
{
    public function test_it_masks_sensitive_keys(): void
    {
        $masker = new DataMasker();
        $data = [
            'id' => 1,
            'username' => 'admin',
            'password' => 'secret_123',
            'api_token' => 'abc-123',
            'nested' => [
                'db_password' => 'qwerty',
            ],
        ];

        $masked = $masker->mask($data);

        $this->assertEquals(1, $masked['id']);
        $this->assertEquals('admin', $masked['username']);
        $this->assertEquals('********', $masked['password']);
        $this->assertEquals('********', $masked['api_token']);
        $this->assertEquals('********', $masked['nested']['db_password']);
    }
}
