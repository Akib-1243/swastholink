<?php

namespace Tests\Integration\AI;

use App\Integrations\AI\AiClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class AiServiceTimeoutTest extends TestCase
{
    public function test_integration(): void
    {
        config(['intelligence.enabled' => true, 'intelligence.url' => 'http://ai:8001', 'intelligence.token' => 'service-test', 'intelligence.probe_token' => 'probe-test']);
        Http::fake(fn () => throw new ConnectionException('timeout'));
        $this->assertFalse((new AiClient)->health());
    }
}
