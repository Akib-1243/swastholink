<?php

declare(strict_types=1);

namespace Tests\Feature\Identity;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

final class AccountRecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_returns_202_for_both_existing_and_unknown_emails(): void
    {
        User::factory()->create(['email' => 'known@example.test']);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/password/forgot', ['email' => 'known@example.test'])
            ->assertStatus(202);

        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson('/api/v1/auth/password/forgot', ['email' => 'unknown@example.test'])
            ->assertStatus(202);
    }

    public function test_disabled_delivery_does_not_issue_recovery_tokens(): void
    {
        $user = User::factory()->create();
        config(['mail.delivery_enabled' => false]);

        $this->postJson('/api/v1/auth/password/forgot', ['email' => $user->email])->assertServiceUnavailable();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_password_reset_validates_token_and_bumps_session_epoch(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@example.test',
            'password' => 'OldPassword1234!',
        ]);

        $token = Password::broker()->createToken($user);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/password/reset', [
                'email' => 'reset@example.test',
                'token' => $token,
                'password' => 'FreshPassword5678!',
                'password_confirmation' => 'FreshPassword5678!',
            ])
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        $this->assertSame(2, $user->refresh()->session_epoch);
    }

    public function test_email_verification_signed_challenge_verifies_user(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'verify@example.test']);
        $this->actingAs($user, 'web');

        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');
        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/email/resend')
            ->assertStatus(202);

        $expires = now()->addMinutes(30)->timestamp;
        $hash = sha1($user->getEmailForVerification());
        $signature = hash_hmac('sha256', "{$user->id}|{$hash}|{$expires}", (string) config('app.key'));

        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson('/api/v1/auth/email/verify', [
                'id' => (string) $user->id,
                'hash' => $hash,
                'expires' => $expires,
                'signature' => $signature,
            ])
            ->assertOk()
            ->assertJsonPath('emailVerified', true);

        $this->assertTrue($user->refresh()->hasVerifiedEmail());
    }
}
