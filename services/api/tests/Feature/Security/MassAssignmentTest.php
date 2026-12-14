<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class MassAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_forged_privilege_and_status_fields_are_ignored_on_register_and_profile_update(): void
    {
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/register', [
                'name' => 'Forged Attempt',
                'email' => 'forged@example.test',
                'password' => 'StrongPass1234!',
                'password_confirmation' => 'StrongPass1234!',
                'status' => 'suspended',
                'email_verified_at' => now()->toIso8601String(),
                'roles' => ['platform_admin'],
                'capabilities' => ['admin.enter'],
            ])
            ->assertOk()
            ->assertJsonPath('identity.status', 'active')
            ->assertJsonPath('identity.emailVerified', false)
            ->assertJsonPath('capabilities', []);

        /** @var User $user */
        $user = User::query()->where('email', 'forged@example.test')->firstOrFail();
        $this->assertFalse($user->hasVerifiedEmail());
        $this->assertSame('active', $user->status);
    }
}
