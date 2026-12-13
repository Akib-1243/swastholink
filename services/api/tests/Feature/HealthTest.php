<?php

namespace Tests\Feature;

use Tests\TestCase;

final class HealthTest extends TestCase
{
    public function test_health_endpoints(): void
    {
        $this->getJson('/api/health')->assertOk()->assertExactJson(['status' => 'ok']);
        $this->getJson('/api/v1/health')->assertOk()->assertExactJson(['status' => 'ok']);
        $this->getJson('/api/health/live')->assertOk()->assertExactJson(['status' => 'live']);
        $this->getJson('/api/health/ready')->assertOk()->assertExactJson(['status' => 'ready']);
    }

    public function test_liveness_does_not_depend_on_the_database(): void
    {
        config(['database.default' => 'unavailable']);

        $this->getJson('/api/health/live')->assertOk()->assertExactJson(['status' => 'live']);
    }

    public function test_readiness_fails_when_the_database_is_unavailable(): void
    {
        config(['database.default' => 'unavailable']);

        $this->getJson('/api/health/ready')
            ->assertServiceUnavailable()
            ->assertExactJson(['status' => 'unavailable']);
    }
}
