<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Notifications\ActionLink;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

final class PhaseOneTest extends TestCase
{
    use RefreshDatabase;

    public function test_denial_survives_rollback_without_untrusted_metadata(): void
    {
        $this->actingAs(User::factory()->unverified()->create())->withHeader('User-Agent', 'private-string')
            ->postJson('/api/v1/onboarding/patient', ['displayName' => 'Synthetic'])->assertForbidden();
        $event = AuditEvent::query()->sole();
        $this->assertSame('access.denied', $event->action);
        $this->assertNull($event->user_agent);
        $this->assertNull($event->ip_address);
        $this->expectException(\InvalidArgumentException::class);
        app(AuditService::class)->record(Request::create('/'), 'auth.login', 'user', reasonCode: 'raw personal information');
    }

    public function test_new_password_policy_counts_bytes_and_rejects_common_values(): void
    {
        foreach (['short123456789', '123456789012345', str_repeat('é', 37)] as $password) {
            $this->postJson('/api/v1/auth/register', ['name' => 'Test', 'email' => 'test@example.test', 'password' => $password, 'password_confirmation' => $password])
                ->assertUnprocessable()->assertJsonValidationErrors('password');
        }
        $this->assertDatabaseCount('users', 0);
    }

    public function test_absolute_expiry_and_idle_expiry_are_independent(): void
    {
        $actor = User::factory()->create(['password' => 'an existing secret']);
        foreach ([['authenticated_at', 43200], ['last_authenticated_activity', 7200]] as [$key,$age]) {
            $this->postJson('/api/v1/auth/login', ['email' => $actor->email, 'password' => 'an existing secret'])->assertOk();
            $this->withSession([$key => now()->timestamp - $age])->getJson('/api/v1/auth/session')->assertUnauthorized();
        }
    }

    public function test_email_change_is_bound_to_the_actor_and_revokes_prior_access(): void
    {
        Notification::fake();
        $actor = User::factory()->create();
        $this->actingAs($actor)->postJson('/api/v1/auth/email/change', ['email' => 'new@example.test'])->assertForbidden();
        $this->withSession(['auth.password_confirmed_at' => now()->timestamp])->postJson('/api/v1/auth/email/change', ['email' => 'new@example.test'])->assertAccepted();
        $this->assertSame($actor->email, $actor->fresh()->email);
        $token = '';
        Notification::assertSentOnDemand(ActionLink::class, function ($link) use (&$token): bool {
            $token = $link->token;

            return true;
        });
        $this->assertNotSame($token, $actor->fresh()->email_change_digest);
        $this->postJson('/api/v1/auth/email/change/confirm', ['token' => str_repeat('x', 64)])->assertForbidden();
        $this->postJson('/api/v1/auth/email/change/confirm', ['token' => $token])->assertOk();
        $this->assertSame('new@example.test', $actor->fresh()->email);
        $this->getJson('/api/v1/auth/session')->assertUnauthorized();
    }

    public function test_password_change_and_token_expiration_invalidate_recovery(): void
    {
        $user = User::factory()->create(['password' => 'the previous secret']);
        $broker = Password::broker();
        $broker->createToken($user);
        $this->actingAs($user)->putJson('/api/v1/auth/password', [
            'current_password' => 'the previous secret', 'password' => 'a longer new password', 'password_confirmation' => 'a longer new password',
        ])->assertOk();
        $this->assertDatabaseCount('password_reset_tokens', 0);
        $token = $broker->createToken($user);
        $this->travel(31)->minutes();
        $this->postJson('/api/v1/auth/password/reset', ['email' => $user->email, 'token' => $token, 'password' => 'another invalid attempt', 'password_confirmation' => 'another invalid attempt'])->assertUnprocessable();
    }

    public function test_privileged_session_has_thirty_minute_idle_limit(): void
    {
        $user = User::factory()->create(['password' => 'a long existing password']);
        $user->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail());
        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'a long existing password'])->assertOk();
        $this->travel(30)->minutes();
        $this->getJson('/api/v1/auth/session')->assertUnauthorized();
    }

    public function test_expired_and_forged_email_challenges_fail_closed(): void
    {
        $user = User::factory()->unverified()->create();
        $payload = ['id' => (string) $user->id, 'hash' => sha1($user->email), 'signature' => 'wrong'];
        $this->actingAs($user)->postJson('/api/v1/auth/email/verify', $payload + ['expires' => now()->subMinute()->timestamp])->assertUnprocessable();
        $this->postJson('/api/v1/auth/email/verify', $payload + ['expires' => now()->addMinute()->timestamp])->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}
