<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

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
}
