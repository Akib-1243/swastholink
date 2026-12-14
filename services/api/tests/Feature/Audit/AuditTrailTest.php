<?php

declare(strict_types=1);

namespace Tests\Feature\Audit;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_activity_returns_only_own_audit_events(): void
    {
        $alice = User::factory()->create(['email' => 'alice@example.test', 'password' => 'AlicePass1234!']);
        $bob = User::factory()->create(['email' => 'bob@example.test', 'password' => 'BobPass123456!']);

        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');
        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/login', ['email' => 'alice@example.test', 'password' => 'AlicePass1234!'])
            ->assertOk();

        $this->actingAs($bob, 'web');
        $bobActivity = $this->getJson('/api/v1/account/security-activity')->assertOk()->json('data');
        $this->assertSame([], $bobActivity);

        $this->actingAs($alice, 'web');
        $aliceActivity = $this->getJson('/api/v1/account/security-activity')->assertOk()->json('data');
        $this->assertNotEmpty($aliceActivity);
        $this->assertSame('auth.login', $aliceActivity[0]['action']);
    }
}
