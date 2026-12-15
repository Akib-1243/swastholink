<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Authentication\Actions\RemoveTrustedDevice;
use App\Modules\Platform\Authentication\Jobs\ExpireAccountRecoveryRequests;
use App\Modules\Platform\Authentication\Models\AccountRecoveryRequest;
use App\Modules\Platform\Authentication\Models\Device;
use App\Modules\Platform\Authentication\Notifications\NewDeviceNotification;
use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class SignInMonitoringTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    private const string CHROME = 'Mozilla/5.0 (Windows NT 10.0) Chrome/140.0 Safari/537.36';

    private const string FIREFOX = 'Mozilla/5.0 (X11; Linux x86_64) Firefox/140.0';

    private function signIn(string $agent, string $password = 'password'): TestResponse
    {
        Auth::forgetGuards();
        $this->flushSession();

        return $this->withHeader('User-Agent', $agent)->postJson('/api/v1/auth/login', ['email' => $this->outsider->email, 'password' => $password]);
    }

    public function test_a_new_device_sends_one_alert_and_a_browser_update_sends_none(): void
    {
        $this->signIn(self::CHROME)->assertOk();
        $this->signIn(str_replace('140', '141', self::CHROME))->assertOk();
        Notification::assertNotSentTo($this->outsider, NewDeviceNotification::class);
        $this->signIn(self::FIREFOX)->assertOk();
        Notification::assertSentToTimes($this->outsider, NewDeviceNotification::class, 1);

        $this->getJson('/api/v1/auth/devices')->assertOk()->assertJsonCount(2, 'data');
        $this->assertSame('trusted', Device::query()->where('label', 'Chrome on Windows')->sole()->trustStatus()->value);
        $this->assertSame('untrusted', Device::query()->where('label', 'Firefox on Linux')->sole()->trustStatus()->value);
        $this->getJson('/api/v1/auth/login-history')->assertOk()->assertJsonPath('meta.total', 3);
    }

    public function test_only_the_owner_can_remove_a_device_and_its_return_is_suspicious(): void
    {
        $this->signIn(self::FIREFOX)->assertOk();
        $this->signIn(self::CHROME)->assertOk();
        $firefox = '/api/v1/auth/devices/'.Device::query()->where('label', 'Firefox on Linux')->sole()->id;
        $chrome = '/api/v1/auth/devices/'.Device::query()->where('label', 'Chrome on Windows')->sole()->id;
        $this->deleteJson($chrome)->assertConflict();
        $this->as($this->owner)->deleteJson($firefox)->assertNotFound();
        $this->as($this->outsider)->deleteJson($firefox)->assertNoContent();
        $this->deleteJson($firefox)->assertNotFound();

        $this->signIn(self::FIREFOX)->assertOk();
        Notification::assertSentTo($this->outsider, SecurityAlertNotification::class, fn ($alert): bool => str_contains($alert->message, 'removed'));
        $this->assertDatabaseHas('audit_events', ['action' => 'auth.login.suspicious', 'reason_code' => 'revoked_device']);
    }

    public function test_removing_a_device_ends_its_sessions_only(): void
    {
        config(['session.driver' => 'database']);
        $row = ['payload' => '', 'last_activity' => now()->timestamp, 'user_id' => $this->outsider->id];
        DB::table('sessions')->insert([...$row, 'id' => 'chrome', 'user_agent' => self::CHROME]);
        DB::table('sessions')->insert([...$row, 'id' => 'firefox', 'user_agent' => self::FIREFOX]);
        DB::table('sessions')->insert([...$row, 'id' => 'other-person', 'user_agent' => self::FIREFOX, 'user_id' => $this->owner->id]);
        $device = Device::query()->create(['user_id' => $this->outsider->id, 'label' => 'Firefox on Linux', 'last_seen_at' => now()]);
        app(RemoveTrustedDevice::class)->handle($this->outsider, $device);
        $this->assertEqualsCanonicalizing(['chrome', 'other-person'], DB::table('sessions')->pluck('id')->all());
    }

    public function test_repeated_wrong_passwords_raise_one_alert(): void
    {
        foreach (range(1, 4) as $attempt) {
            $this->signIn(self::CHROME, 'wrong-password')->assertUnauthorized();
        }
        Notification::assertNothingSentTo($this->outsider);
        $this->signIn(self::CHROME, 'wrong-password')->assertUnauthorized();
        $this->travel(2)->minutes();
        $this->signIn(self::CHROME, 'wrong-password')->assertUnauthorized();
        Notification::assertSentToTimes($this->outsider, SecurityAlertNotification::class, 1);
        $this->assertSame(1, DB::table('audit_events')->where('action', 'auth.login.suspicious')->whereNull('actor_user_id')->count());
    }

    public function test_expired_password_resets_are_removed(): void
    {
        DB::table('password_reset_tokens')->insert([
            ['email' => 'old@example.test', 'token' => 'x', 'created_at' => now()->subMinutes(31)],
            ['email' => 'new@example.test', 'token' => 'x', 'created_at' => now()->subMinutes(5)],
        ]);
        (new ExpireAccountRecoveryRequests)->handle();
        $this->assertSame('new@example.test', AccountRecoveryRequest::query()->sole()->email);
        $this->assertTrue(AccountRecoveryRequest::query()->sole()->status()->isOpen());
    }
}
