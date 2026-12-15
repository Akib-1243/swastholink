<?php

declare(strict_types=1);

namespace Tests\Feature\AccessControl;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AdministratorBootstrapTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_verified_account_becomes_the_first_administrator_once(): void
    {
        $first = User::factory()->create(['email' => 'first@example.test']);
        User::factory()->create(['email' => 'second@example.test']);

        $this->artisan('admin:bootstrap', ['email' => ' First@Example.test '])->assertSuccessful();

        $event = AuditEvent::query()->sole();
        $this->assertSame(['role.grant', (string) $first->id, 'platform_admin', null],
            [$event->action, $event->target_id, $event->role_code, $event->actor_user_id]);
        $this->actingAs($first, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp])
            ->getJson('/api/v1/identity/accounts')->assertOk();

        $this->artisan('admin:bootstrap', ['email' => 'second@example.test'])
            ->expectsOutputToContain('already exists')->assertFailed();
        $this->assertSame([$first->id], $this->administrators());
    }

    public function test_an_ineligible_account_is_refused_without_side_effects(): void
    {
        User::factory()->unverified()->create(['email' => 'unverified@example.test']);
        User::factory()->create(['email' => 'suspended@example.test'])->forceFill(['status' => 'suspended'])->save();

        foreach (['unverified@example.test', 'suspended@example.test', 'missing@example.test'] as $email) {
            $this->artisan('admin:bootstrap', ['email' => $email])->assertFailed();
        }

        $this->assertSame([], $this->administrators());
        $this->assertDatabaseCount('audit_events', 0);
    }

    /** @return list<int> */
    private function administrators(): array
    {
        return array_values(Role::query()->where('code', 'platform_admin')->sole()->users()->pluck('users.id')->all());
    }
}
