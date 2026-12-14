<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Enums\AccountStatus;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Identity\Services\AccountService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AccountLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private function transition(User $user, AccountStatus $next): User
    {
        $this->seed(RoleSeeder::class);
        $actor = User::factory()->create();
        $actor->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail());
        request()->setUserResolver(fn (): User => $actor);

        return app(AccountService::class)->transition(request(), $user->id, $next, 'policy_violation');
    }

    public function test_suspending_an_account_sets_status_bumps_epoch_and_writes_an_audit_event(): void
    {
        $user = User::factory()->create(['status' => AccountStatus::Active->value]);
        $originalEpoch = (int) $user->session_epoch;

        $updated = $this->transition($user, AccountStatus::Suspended);

        $this->assertSame(AccountStatus::Suspended->value, $updated->status);
        $this->assertSame($originalEpoch + 1, (int) $updated->session_epoch);

        $event = AuditEvent::query()
            ->where('target_type', 'user')
            ->where('target_id', (string) $user->id)
            ->where('action', 'account.suspend')
            ->first();

        $this->assertNotNull($event);
        $this->assertSame('policy_violation', $event->reason_code);
        $this->assertSame('success', $event->outcome);
    }

    public function test_reactivating_a_suspended_account_restores_active_status_without_changing_epoch(): void
    {
        $user = User::factory()->create(['status' => AccountStatus::Suspended->value]);
        $epoch = (int) $user->session_epoch;

        $updated = $this->transition($user, AccountStatus::Active);

        $this->assertSame(AccountStatus::Active->value, $updated->status);
        $this->assertSame($epoch, (int) $updated->session_epoch);
    }

    public function test_closing_an_account_is_terminal(): void
    {
        $user = User::factory()->create(['status' => AccountStatus::Active->value]);

        $updated = $this->transition($user, AccountStatus::Closed);

        $this->assertSame(AccountStatus::Closed->value, $updated->status);
        $this->assertTrue(AccountStatus::Closed->isTerminal());
        $this->assertFalse(AccountStatus::Closed->canAuthenticate());
    }

    public function test_a_suspended_account_cannot_authenticate(): void
    {
        User::factory()->create([
            'email' => 'suspended@example.test',
            'password' => 'StrongPass1234!',
            'status' => AccountStatus::Suspended->value,
        ]);

        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/auth/login', [
                'email' => 'suspended@example.test',
                'password' => 'StrongPass1234!',
            ])
            ->assertStatus(403);
    }
}
