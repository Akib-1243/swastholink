<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class InternalServiceAuthenticationTest extends TestCase
{
    public function test_probe_and_service_credentials_are_not_interchangeable(): void
    {
        config(['intelligence.enabled' => true, 'intelligence.url' => 'http://ai:8001',
            'intelligence.token' => 'synthetic-service', 'intelligence.probe_token' => 'synthetic-probe']);
        Http::preventStrayRequests();
        Http::fake(['http://ai:8001/v1/health' => Http::response(['status' => 'ok'])]);
        $this->withToken('synthetic-service')->getJson('/api/health/ai')->assertUnauthorized();
        Http::assertNothingSent();
        $this->withToken('synthetic-probe')->getJson('/api/health/ai')->assertOk()->assertExactJson(['status' => 'ok']);
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer synthetic-service'));
    }
}
