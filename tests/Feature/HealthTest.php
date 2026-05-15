<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class HealthTest extends TestCase
{
    public function test_root_endpoint_returns_metadata(): void
    {
        $this->getJson('/')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('data.name', 'Laravel Monolith');
    }

    public function test_health_endpoint_returns_healthy_status(): void
    {
        $this->getJson('/health')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('data.status', 'healthy');
    }

    public function test_api_health_endpoint_returns_healthy_status(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('data.status', 'healthy');
    }
}
