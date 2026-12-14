<?php

namespace Tests\Integration\AI;

use App\Integrations\AI\AiClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class AiClientTest extends TestCase
{
    public function test_integration(): void
    {
        config(['intelligence.enabled' => true, 'intelligence.url' => 'http://ai:8001', 'intelligence.token' => 'service-test', 'intelligence.probe_token' => 'probe-test']);
        Http::fake(['http://ai:8001/v1/health' => Http::response(['status' => 'ok'], 200, ['Content-Type' => 'application/json'])]);
        $this->assertTrue((new AiClient)->health());
    }
}
