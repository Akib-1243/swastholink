<?php

namespace Tests\Integration\AI;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class AiHealthContractTest extends TestCase
{
    public function test_integration(): void
    {
        config(['intelligence.enabled' => true, 'intelligence.url' => 'http://ai:8001', 'intelligence.token' => 'service-test', 'intelligence.probe_token' => 'probe-test']);
        Http::fake(['*' => Http::response(['status' => 'ok'], 200, ['Content-Type' => 'application/json'])]);
        $this->getJson('/api/health/ai', ['Authorization' => 'Bearer probe-test'])->assertOk()->assertExactJson(['status' => 'ok']);
    }
}
