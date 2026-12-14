<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class HealthReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_shallow_liveness_and_readiness_endpoints_succeed_without_ai(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJson(['status' => 'ok'])
            ->assertHeader('Cache-Control', 'no-store, private');

        $this->getJson('/api/health/live')
            ->assertOk()
            ->assertJson(['status' => 'live']);

        $this->getJson('/api/health/ready')
            ->assertOk()
            ->assertJson(['status' => 'ready']);

        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJson(['status' => 'ok']);
    }

    public function test_ai_health_probe_rejects_missing_or_shared_service_token(): void
    {
        config([
            'intelligence.token' => 'service-secret-123',
            'intelligence.probe_token' => 'service-secret-123',
        ]);

        // Missing token -> 401
        $this->getJson('/api/health/ai')->assertStatus(401);

        // Probe token equal to service token -> 401 (enforces separate credential)
        $this->withHeader('Authorization', 'Bearer service-secret-123')
            ->getJson('/api/health/ai')
            ->assertStatus(401);
    }
}
