<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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

    public function test_repeated_denials_cannot_flood_the_append_only_audit_table(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->withHeader('Origin', 'https://untrusted.example')
                ->postJson('/api/v1/auth/login', ['email' => 'nobody@example.test', 'password' => 'WrongPassword123!'])
                ->assertForbidden();
        }
        $this->assertSame(20, AuditEvent::query()->where('action', 'access.denied')->count());

        // Anonymous noise must not consume a signed-in actor's budget.
        $actor = User::factory()->create();
        $this->actingAs($actor, 'web')->postJson('/api/v1/auth/logout')->assertForbidden();
        $this->assertSame(1, AuditEvent::query()->where('actor_user_id', $actor->id)->count());
    }

    public function test_login_hashes_once_for_an_unknown_address(): void
    {
        Hash::spy();

        $this->postJson('/api/v1/auth/login', ['email' => 'nobody@example.test', 'password' => 'WrongPassword123!'])
            ->assertUnauthorized();

        Hash::shouldHaveReceived('make')->once();
    }
}
