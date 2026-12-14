<?php

namespace Tests\Integration\AI;

use Tests\TestCase;

final class AiCredentialIsolationTest extends TestCase
{
    public function test_integration(): void
    {
        config(['intelligence.enabled' => true, 'intelligence.url' => 'http://ai:8001', 'intelligence.token' => 'service-test', 'intelligence.probe_token' => 'probe-test']);
        $this->getJson('/api/health/ai', ['Authorization' => 'Bearer service-test'])->assertUnauthorized();
    }
}
