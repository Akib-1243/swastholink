<?php

declare(strict_types=1);

namespace Tests\Feature\Identity;

use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_user_can_register_fetch_session_update_profile_change_password_and_logout(): void
    {
        $csrf = $this->getJson('/api/v1/auth/csrf')
            ->assertOk()
            ->json('token');

        $register = $this->withHeader('X-CSRF-TOKEN', (string) $csrf)
            ->postJson('/api/v1/auth/register', [
                'name' => 'Amina Rahman',
                'email' => 'Amina@Example.Test',
                'password' => 'StrongPass1234!',
                'password_confirmation' => 'StrongPass1234!',
            ]);

        $register->assertOk()
            ->assertJsonPath('identity.name', 'Amina Rahman')
            ->assertJsonPath('identity.email', 'amina@example.test')
            ->assertJsonPath('identity.emailVerified', false)
            ->assertJsonPath('identity.status', 'active')
            ->assertJsonStructure(['sessionId', 'identity', 'participations', 'memberships', 'capabilities', 'expiresAt']);

        $this->getJson('/api/v1/auth/session')
            ->assertOk()
            ->assertJsonPath('identity.email', 'amina@example.test');

        $token = (string) session()->token();
        $this->withHeader('X-CSRF-TOKEN', $token)
            ->patchJson('/api/v1/auth/profile', ['name' => 'Amina R.'])
            ->assertOk()
            ->assertJsonPath('identity.name', 'Amina R.');

        $pwdRes = $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->putJson('/api/v1/auth/password', [
                'current_password' => 'StrongPass1234!',
                'password' => 'NewerStrongPass5678!',
                'password_confirmation' => 'NewerStrongPass5678!',
            ]);

        $pwdRes->assertOk()->assertJsonPath('status', 'ok')->assertJsonStructure(['status', 'csrfToken']);

        $newCsrf = (string) $pwdRes->json('csrfToken');
        $this->withHeader('X-CSRF-TOKEN', $newCsrf)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        $this->getJson('/api/v1/auth/session')->assertStatus(401);
    }

    public function test_duplicate_registration_returns_422_with_field_errors(): void
    {
        User::factory()->create(['email' => 'dup@example.test']);

        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/register', [
                'name' => 'Duplicate User',
                'email' => 'DUP@example.test',
                'password' => 'StrongPass1234!',
                'password_confirmation' => 'StrongPass1234!',
            ])
            ->assertStatus(422)
            ->assertJsonStructure(['status', 'message', 'errors' => ['email']]);
    }

    public function test_suspended_user_is_denied_login_with_403(): void
    {
        User::factory()->create([
            'email' => 'suspended@example.test',
            'password' => 'StrongPass1234!',
            'status' => 'suspended',
        ]);

        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/login', [
                'email' => 'suspended@example.test',
                'password' => 'StrongPass1234!',
            ])
            ->assertStatus(403);
    }

    public function test_invalid_credentials_return_401(): void
    {
        User::factory()->create([
            'email' => 'valid@example.test',
            'password' => 'StrongPass1234!',
        ]);

        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/login', [
                'email' => 'valid@example.test',
                'password' => 'WrongPassword999!',
            ])
            ->assertStatus(401);
    }
}
