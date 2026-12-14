<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

final class GatewayTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'synthetic-gateway-key-for-tests-only';

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.require_gateway' => true, 'app.gateway_shared_secret' => self::SECRET]);
    }

    public function test_gateway_enforcement_preserves_public_health_probes_but_rejects_untrusted_requests(): void
    {
        $this->getJson('/up')->assertOk();
        $this->getJson('/ready')->assertOk();
        $this->getJson('/api/health/ready')->assertOk();
        $this->getJson('/api/health/ai')->assertForbidden();
        $this->getJson('/api/v1/auth/csrf')->assertForbidden();
        $spoof = (string) Str::uuid();
        $failed = $this->withHeaders(['X-Gateway-Secret' => 'wrong', 'X-Request-ID' => $spoof])
            ->getJson('/api/v1/health')->assertForbidden()->assertHeader('X-Request-ID');
        $this->assertNotSame($spoof, $failed->headers->get('X-Request-ID'));
        config(['app.gateway_shared_secret' => '']);
        $this->getJson('/api/v1/health')->assertForbidden();
    }

    public function test_shared_service_credentials_block_readiness_and_api_access_but_not_liveness(): void
    {
        config(['intelligence.token' => self::SECRET]);
        $this->withHeader('X-Gateway-Secret', self::SECRET)
            ->getJson('/api/v1/health')->assertForbidden();
        $this->getJson('/ready')->assertServiceUnavailable()->assertExactJson(['status' => 'unavailable']);
        $this->getJson('/api/health/live')->assertOk();
    }

    public function test_deployed_origin_cannot_be_ready_with_an_insecure_session_cookie(): void
    {
        config(['app.env' => 'production', 'app.url' => 'https://demo.example.test', 'session.secure' => false]);
        $this->getJson('/ready')->assertServiceUnavailable()->assertExactJson(['status' => 'unavailable']);
    }

    public function test_hosted_readiness_rejects_insecure_database_tls(): void
    {
        config([
            'app.env' => 'production',
            'app.url' => 'https://demo.example.test',
            'session.secure' => true,
            'session.http_only' => true,
            'session.encrypt' => true,
            'session.domain' => null,
            'session.driver' => 'database',
            'database.connections.pgsql.sslmode' => 'prefer',
        ]);
        $this->getJson('/ready')->assertServiceUnavailable()->assertExactJson(['status' => 'unavailable']);
    }

    public function test_gateway_credentials_are_consumed_and_do_not_confer_user_authority(): void
    {
        Route::get('/api/probe', static fn () => [
            'ip' => request()->ip(),
            'has_secret' => request()->hasHeader('X-Gateway-Secret'),
        ]);
        $id = (string) Str::uuid();
        $this->withHeaders([
            'X-Gateway-Secret' => self::SECRET,
            'X-Gateway-Client-IP' => '192.0.2.4',
            'X-Forwarded-For' => '192.0.2.5',
            'X-Request-ID' => $id,
            'X-Auth-Role' => 'platform_admin',
        ])->getJson('/api/probe')->assertOk()->assertHeader('X-Request-ID', $id)
            ->assertExactJson(['ip' => '192.0.2.4', 'has_secret' => false]);
        $this->getJson('/api/v1/auth/session')->assertUnauthorized();
    }

    public function test_gateway_does_not_bypass_csrf_or_json_limits(): void
    {
        $this->app['env'] = 'local';
        $this->withHeader('X-Gateway-Secret', self::SECRET)
            ->postJson('/api/v1/auth/login')->assertStatus(419);
        $this->postJson('/api/v1/auth/login', ['data' => str_repeat('x', 262144)])->assertStatus(413);
    }

    public function test_request_host_does_not_extend_the_origin_allowlist(): void
    {
        $this->withHeaders(['X-Gateway-Secret' => self::SECRET, 'Origin' => 'https://foreign.example.test'])
            ->postJson('https://foreign.example.test/api/v1/auth/login')->assertForbidden();
    }
}
