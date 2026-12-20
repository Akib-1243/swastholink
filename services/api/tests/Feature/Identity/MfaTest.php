<?php

declare(strict_types=1);

namespace Tests\Feature\Identity;

use App\Modules\Platform\Authentication\Services\TotpService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Two-factor authentication with an authenticator app (gap G-22, Slice 31). */
final class MfaTest extends TestCase
{
    use RefreshDatabase;

    private const string EMAIL = 'mfa@example.test';

    private const string PASSWORD = 'MfaPass12345!';

    private TotpService $totp;

    protected function setUp(): void
    {
        parent::setUp();
        // The credentials limiter (5 a minute per email) is covered by RateLimitTest; this test makes more calls on purpose.
        $this->withoutMiddleware(ThrottleRequests::class);
        if (blank(config('app.key'))) {
            config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        }
        $this->totp = app(TotpService::class);
        User::factory()->create(['email' => self::EMAIL, 'password' => self::PASSWORD, 'email_verified_at' => now()]);
    }

    private function signIn(): TestResponse
    {
        return $this->postJson('/api/v1/auth/login', ['email' => self::EMAIL, 'password' => self::PASSWORD]);
    }

    /**
     * Signs in and enrols an authenticator.
     *
     * @return array{0: string, 1: list<string>} the secret, and the recovery codes (shown once)
     */
    private function enrol(): array
    {
        $this->signIn()->assertOk();
        $secret = (string) $this->postJson('/api/v1/auth/mfa/totp/setup')->assertCreated()->json('secret');
        $codes = $this->postJson('/api/v1/auth/mfa/totp/confirm', ['code' => $this->totp->code($secret)])->assertOk()->json('recoveryCodes');

        return [$secret, $codes];
    }

    /** A code from the step after the last one used, so a previous code never blocks this one. */
    private function nextCode(string $secret): string
    {
        $step = (int) DB::table('mfa_methods')->whereNotNull('confirmed_at')->whereNull('disabled_at')->value('last_used_step');

        return $this->totp->code($secret, $step + 1);
    }

    private function wrongCode(string $secret): string
    {
        return $this->nextCode($secret) === '000000' ? '111111' : '000000';
    }

    public function test_a_totp_code_completes_the_sign_in_and_one_code_never_works_twice(): void
    {
        $this->signIn()->assertOk();
        $this->getJson('/api/v1/auth/mfa')->assertOk()
            ->assertExactJson(['enabled' => false, 'confirmedAt' => null, 'recoveryCodesRemaining' => 0]);

        $setup = $this->postJson('/api/v1/auth/mfa/totp/setup')->assertCreated();
        $secret = (string) $setup->json('secret');
        $this->assertSame(32, strlen($secret));
        $this->assertStringStartsWith('otpauth://totp/', (string) $setup->json('otpauthUri'));
        $this->assertStringContainsString('secret='.$secret, (string) $setup->json('otpauthUri'));

        $this->postJson('/api/v1/auth/mfa/totp/confirm', ['code' => $this->wrongCode($secret)])
            ->assertUnprocessable()->assertJsonValidationErrors('code');

        $confirmed = $this->postJson('/api/v1/auth/mfa/totp/confirm', ['code' => $this->totp->code($secret)])->assertOk()
            ->assertJsonStructure(['confirmedAt', 'recoveryCodes']);
        $codes = $confirmed->json('recoveryCodes');
        $this->assertCount(8, $codes);
        // Only digests are kept, never a code in the clear.
        $this->assertDatabaseCount('mfa_recovery_codes', 8);
        $this->assertSame(0, DB::table('mfa_recovery_codes')->whereIn('code_digest', $codes)->count());
        $this->assertSame(8, DB::table('mfa_recovery_codes')->whereRaw('length(code_digest) = 64')->count());
        $this->getJson('/api/v1/auth/mfa')->assertOk()->assertJson(['enabled' => true, 'recoveryCodesRemaining' => 8]);
        $this->postJson('/api/v1/auth/mfa/totp/setup')->assertStatus(409);

        // A new sign-in stops at the password: no session until a code is given.
        $this->postJson('/api/v1/auth/logout')->assertOk();
        $this->signIn()->assertStatus(202)->assertJson(['status' => 'mfa_required', 'methods' => ['totp']])
            ->assertJsonStructure(['status', 'methods', 'expiresAt']);
        $this->getJson('/api/v1/auth/session')->assertUnauthorized();

        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $this->wrongCode($secret)])->assertUnauthorized();

        $code = $this->nextCode($secret);
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $code])->assertOk()
            ->assertJsonPath('identity.email', self::EMAIL)
            ->assertJsonStructure(['sessionId', 'identity', 'participations', 'memberships', 'capabilities', 'expiresAt']);
        $this->getJson('/api/v1/auth/session')->assertOk()->assertJsonPath('identity.email', self::EMAIL);
        $this->assertSame(1, DB::table('audit_events')->where('action', 'auth.mfa.verify')->count());

        // The same code is not accepted a second time.
        $this->postJson('/api/v1/auth/logout')->assertOk();
        $this->signIn()->assertStatus(202);
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $code])->assertUnauthorized();
        $this->getJson('/api/v1/auth/session')->assertUnauthorized();
    }

    public function test_a_recovery_code_signs_in_once(): void
    {
        [$secret, $codes] = $this->enrol();
        $this->postJson('/api/v1/auth/logout')->assertOk();

        $this->signIn()->assertStatus(202);
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $codes[0]])->assertOk()->assertJsonPath('identity.email', self::EMAIL);
        $this->getJson('/api/v1/auth/mfa')->assertOk()->assertJson(['enabled' => true, 'recoveryCodesRemaining' => 7]);

        $this->postJson('/api/v1/auth/logout')->assertOk();
        $this->signIn()->assertStatus(202);
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $codes[0]])->assertUnauthorized();
        // A recovery code is read without regard to case.
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => strtolower($codes[1])])->assertOk();
    }

    public function test_enrolment_needs_a_verified_email_and_a_fresh_password_confirmation(): void
    {
        $this->signIn()->assertOk();
        $this->travel(11)->minutes();
        $this->postJson('/api/v1/auth/mfa/totp/setup')->assertForbidden();
        $this->assertDatabaseCount('mfa_methods', 0);

        // Signing in again refreshes the confirmation.
        $this->signIn()->assertOk();
        $this->postJson('/api/v1/auth/mfa/totp/setup')->assertCreated();

        // An account whose email is not verified cannot enrol either.
        User::factory()->create(['email' => 'unverified@example.test', 'password' => self::PASSWORD, 'email_verified_at' => null]);
        $this->postJson('/api/v1/auth/logout')->assertOk();
        $this->postJson('/api/v1/auth/login', ['email' => 'unverified@example.test', 'password' => self::PASSWORD])->assertOk();
        $this->postJson('/api/v1/auth/mfa/totp/setup')->assertForbidden();
    }

    public function test_disabling_needs_a_valid_code_and_clears_the_recovery_codes(): void
    {
        [$secret, $codes] = $this->enrol();
        $this->postJson('/api/v1/auth/mfa/totp/disable', ['code' => $this->wrongCode($secret)])
            ->assertUnprocessable()->assertJsonValidationErrors('code');
        $this->getJson('/api/v1/auth/mfa')->assertOk()->assertJson(['enabled' => true]);

        $this->postJson('/api/v1/auth/mfa/totp/disable', ['code' => $codes[0]])->assertOk()->assertJson(['status' => 'ok']);
        $this->getJson('/api/v1/auth/mfa')->assertOk()
            ->assertExactJson(['enabled' => false, 'confirmedAt' => null, 'recoveryCodesRemaining' => 0]);
        $this->assertDatabaseCount('mfa_recovery_codes', 0);
        $this->assertNotNull(DB::table('mfa_methods')->value('disabled_at'));
        $this->postJson('/api/v1/auth/mfa/totp/disable', ['code' => $codes[1]])->assertStatus(409);

        // The next sign-in needs no code again.
        $this->postJson('/api/v1/auth/logout')->assertOk();
        $this->signIn()->assertOk()->assertJsonPath('identity.email', self::EMAIL);
        $this->assertSame(1, DB::table('audit_events')->where('action', 'auth.mfa.disable')->count());
    }

    public function test_recovery_codes_can_be_replaced_with_a_valid_code(): void
    {
        [, $codes] = $this->enrol();
        $this->postJson('/api/v1/auth/mfa/recovery-codes', ['code' => 'WRONGCODE1'])
            ->assertUnprocessable()->assertJsonValidationErrors('code');

        $next = $this->postJson('/api/v1/auth/mfa/recovery-codes', ['code' => $codes[2]])->assertOk()
            ->assertJsonStructure(['recoveryCodes'])->json('recoveryCodes');
        $this->assertCount(8, $next);
        $this->assertSame([], array_intersect($codes, $next));
        $this->getJson('/api/v1/auth/mfa')->assertOk()->assertJson(['recoveryCodesRemaining' => 8]);

        // The old codes no longer open the door; the new ones do.
        $this->postJson('/api/v1/auth/logout')->assertOk();
        $this->signIn()->assertStatus(202);
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $codes[0]])->assertUnauthorized();
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $next[0]])->assertOk();
        $this->assertSame(1, DB::table('audit_events')->where('action', 'auth.mfa.recovery_codes')->count());
    }

    public function test_a_challenge_expires_and_too_many_wrong_codes_end_it(): void
    {
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => '123456'])->assertUnauthorized();

        [$secret] = $this->enrol();
        $wrong = $this->wrongCode($secret);
        $this->postJson('/api/v1/auth/logout')->assertOk();

        // Five wrong codes use up the challenge, even for a correct code afterwards.
        $this->signIn()->assertStatus(202);
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/mfa/verify', ['code' => $wrong])->assertUnauthorized();
        }
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $this->nextCode($secret)])->assertUnauthorized()
            ->assertJsonPath('detail', 'Too many verification attempts. Sign in again.');
        $this->getJson('/api/v1/auth/session')->assertUnauthorized();

        // A fresh challenge works.
        $this->signIn()->assertStatus(202);
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $this->nextCode($secret)])->assertOk();

        // An old challenge is not valid after ten minutes.
        $this->postJson('/api/v1/auth/logout')->assertOk();
        $this->signIn()->assertStatus(202);
        $this->travel(11)->minutes();
        $this->postJson('/api/v1/auth/mfa/verify', ['code' => $this->nextCode($secret)])->assertUnauthorized()
            ->assertJsonPath('detail', 'No sign-in is waiting for a verification code. Sign in again.');
    }
}
