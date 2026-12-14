<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

final class DirectOriginSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_probes_and_csrf_are_available_without_credentials(): void
    {
        $this->getJson('/up')->assertOk();
        $this->getJson('/ready')->assertOk();
        $this->getJson('/api/health/ready')->assertOk();
        $this->getJson('/api/v1/health')->assertOk();
        $this->getJson('/api/health/ai')->assertUnauthorized();
        $csrf = $this->getJson('/api/v1/auth/csrf')->assertSuccessful()->assertJsonStructure(['token']);
        $this->assertStringContainsString('no-store', (string) $csrf->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', (string) $csrf->headers->get('Cache-Control'));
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

    public function test_direct_requests_cannot_spoof_identity_or_client_address(): void
    {
        Route::get('/api/probe', static fn () => ['ip' => request()->ip()]);
        $headers = [
            'X-Gateway-Client-IP' => '192.0.2.4',
            'X-Forwarded-For' => '192.0.2.5',
            'X-Auth-Role' => 'platform_admin',
            'X-User-ID' => '1',
        ];
        $this->withHeaders($headers)->getJson('/api/probe')->assertOk()
            ->assertJsonMissing(['ip' => '192.0.2.4'])->assertJsonMissing(['ip' => '192.0.2.5']);
        foreach (['/api/v1/auth/session', '/api/v1/identity/me', '/api/v1/identity/accounts', '/api/v1/audit-events', '/api/v1/workspaces'] as $path) {
            $this->withHeaders($headers)->getJson($path)->assertUnauthorized();
        }
    }

    public function test_forwarding_headers_are_only_used_from_configured_proxy_addresses(): void
    {
        config(['trustedproxy.proxies' => ['192.0.2.10']]);
        Route::get('/api/proxy-probe', static fn () => [
            'ip' => request()->ip(), 'secure' => request()->isSecure(), 'host' => request()->getHost(),
        ]);
        $headers = [
            'X-Forwarded-For' => '192.0.2.20',
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'forged.example.test',
        ];
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.11'])
            ->getJson('http://localhost/api/proxy-probe', $headers)
            ->assertOk()->assertExactJson(['ip' => '192.0.2.11', 'secure' => false, 'host' => 'localhost']);
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
            ->getJson('http://localhost/api/proxy-probe', $headers)
            ->assertOk()->assertExactJson(['ip' => '192.0.2.20', 'secure' => true, 'host' => 'localhost']);
    }

    public function test_browser_bootstrap_sets_host_only_secure_session_and_csrf_cookies(): void
    {
        config([
            'session.cookie' => 'swastholink-session', 'session.domain' => null,
            'session.path' => '/', 'session.secure' => true,
            'session.http_only' => true, 'session.same_site' => 'lax',
            'session.partitioned' => false,
        ]);
        $response = $this->getJson('https://localhost/api/v1/auth/csrf')
            ->assertOk()->assertJsonStructure(['token']);
        $cookies = collect($response->headers->getCookies())->keyBy(fn ($cookie) => $cookie->getName());
        $session = $cookies->get('swastholink-session');
        $csrf = $cookies->get('XSRF-TOKEN');
        $this->assertNotNull($session);
        $this->assertNotNull($csrf);
        foreach ([$session, $csrf] as $cookie) {
            $this->assertEmpty($cookie->getDomain());
            $this->assertSame('/', $cookie->getPath());
            $this->assertTrue($cookie->isSecure());
            $this->assertSame('lax', $cookie->getSameSite());
        }
        $this->assertTrue($session->isHttpOnly());
        $this->assertFalse($csrf->isHttpOnly());
    }

    public function test_direct_requests_do_not_bypass_csrf_or_json_limits(): void
    {
        $this->app['env'] = 'local';
        $this->postJson('/api/v1/auth/login')->assertStatus(419);
        $this->postJson('/api/v1/auth/login', ['data' => str_repeat('x', 262144)])->assertStatus(413);
    }

    public function test_request_host_does_not_extend_the_origin_allowlist(): void
    {
        $this->withHeaders(['Origin' => 'https://foreign.example.test'])
            ->postJson('https://foreign.example.test/api/v1/auth/login')->assertForbidden();
    }
}
