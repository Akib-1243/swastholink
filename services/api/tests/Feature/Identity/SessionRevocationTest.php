<?php

declare(strict_types=1);

namespace Tests\Feature\Identity;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class SessionRevocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_revoking_other_sessions_requires_recent_password_confirmation(): void
    {
        $user = User::factory()->create([
            'email' => 'sessions@example.test',
            'password' => 'SessionPass1234!',
        ]);

        $this->actingAs($user, 'web');
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->getJson('/api/v1/auth/sessions')
            ->assertOk()
            ->assertJsonStructure([['revocationHandle', 'deviceLabel', 'lastActiveAt', 'isCurrent']]);

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/sessions/revoke-others')
            ->assertStatus(403);

        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson('/api/v1/auth/confirm-password', ['password' => 'SessionPass1234!'])
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson('/api/v1/auth/sessions/revoke-others')
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        $this->getJson('/api/v1/account/security-activity')
            ->assertOk()
            ->assertJsonStructure(['data', 'meta' => ['page', 'perPage', 'total']]);
    }
}
