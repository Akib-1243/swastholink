<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_endpoint_is_rate_limited_after_repeated_failures(): void
    {
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $status = 200;
        for ($i = 0; $i < 6; $i++) {
            $res = $this->withHeader('X-CSRF-TOKEN', $csrf)
                ->postJson('/api/v1/auth/login', [
                    'email' => 'nobody@example.test',
                    'password' => 'WrongPassword123!',
                ]);
            $status = $res->getStatusCode();
            if ($status === 429) {
                $this->assertSame(5, $i);
                $res->assertHeader('Retry-After');
                break;
            }
        }

        $this->assertSame(429, $status);
    }
}
