<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\TestCase;

final class SecurityHeadersTest extends TestCase
{
    public function test_api_responses_include_required_security_headers_and_request_id(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'no-referrer')
            ->assertHeader('X-Request-ID');

        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('private', $cacheControl);
    }

    public function test_valid_incoming_request_id_is_propagated(): void
    {
        $uuid = '11111111-2222-4333-8444-555555555555';

        $this->withHeader('X-Request-ID', $uuid)
            ->getJson('/api/v1/health')
            ->assertOk()
            ->assertHeader('X-Request-ID', $uuid);
    }

    public function test_local_swagger_displays_the_read_only_business_inventory(): void
    {
        $this->app->instance('env', 'local');

        $this->get('/docs')
            ->assertOk()
            ->assertSee('data-spec-url="/openapi.json"', false)
            ->assertSee('data-allow-requests="false"', false);

        $response = $this->get('/openapi.json')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json');

        $this->assertInstanceOf(BinaryFileResponse::class, $response->baseResponse);
        $spec = json_decode($response->baseResponse->getFile()->getContent(), true, flags: JSON_THROW_ON_ERROR);
        $this->assertTrue($spec['x-release-blocked']);
    }

    public function test_hosted_swagger_only_documents_the_approved_public_health_routes(): void
    {
        $this->app->instance('env', 'production');

        $this->get('/docs')->assertNotFound();
        $this->get('/openapi.json')->assertNotFound();

        $this->get('/api/docs')
            ->assertOk()
            ->assertSee('data-spec-url="/api/openapi.json"', false)
            ->assertSee('data-allow-requests="true"', false);

        $response = $this->get('/api/openapi.json')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertHeader('Cache-Control', 'no-store, private');

        $this->assertInstanceOf(BinaryFileResponse::class, $response->baseResponse);
        $spec = json_decode($response->baseResponse->getFile()->getContent(), true, flags: JSON_THROW_ON_ERROR);
        $this->assertEqualsCanonicalizing([
            '/api/health', '/api/v1/health', '/api/health/live', '/api/health/ready',
        ], array_keys($spec['paths']));
        foreach ($spec['paths'] as $operations) {
            $this->assertSame(['get'], array_keys($operations));
        }
    }
}
