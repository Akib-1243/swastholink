<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class OriginValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_untrusted_origin_is_rejected_on_unsafe_mutation(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'https://evil.example.test',
        ])->postJson('/api/v1/auth/login', [
            'email' => 'user@example.com',
            'password' => 'SecretPass123!',
        ]);

        $response->assertStatus(403);
    }

    public function test_allowlisted_origin_is_permitted_on_unsafe_mutation(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'http://localhost:3001',
        ])->postJson('/api/v1/auth/login', [
            'email' => 'missing@example.com',
            'password' => 'WrongPassword123!',
        ]);

        // Passes Origin validation and reaches authentication check (401)
        $response->assertStatus(401);
    }

    public function test_safe_get_requests_are_not_blocked_by_origin_middleware(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'https://external.example.test',
        ])->getJson('/api/health');

        $response->assertOk()->assertJson(['status' => 'ok']);
    }
}
