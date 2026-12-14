<?php

declare(strict_types=1);

namespace Tests\Feature\AccessControl;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class RoleAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_privileged_grants_require_freshness_and_cannot_promote_self(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $other = User::factory()->create();
        $admin->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail());
        $path = '/api/v1/authorization/accounts/'.$other->id.'/roles/';
        $body = ['roleCode' => 'audit_reader'];
        $this->actingAs($admin)->withSession(['auth.password_confirmed_at' => now()->subMinutes(10)->timestamp])
            ->postJson($path.'grant', $body)->assertForbidden();
        $this->withSession(['auth.password_confirmed_at' => now()->timestamp])
            ->postJson('/api/v1/authorization/accounts/'.$admin->id.'/roles/grant', $body)->assertForbidden();
        $this->postJson($path.'grant', $body)->assertNoContent();
        $this->postJson($path.'grant', $body)->assertConflict();
        $this->assertTrue($other->roles()->where('code', 'audit_reader')->exists());
        $this->postJson($path.'revoke', $body)->assertNoContent();
        $this->assertFalse($other->roles()->exists());
        $this->actingAs($other)->postJson('/api/v1/authorization/accounts/'.$admin->id.'/roles/revoke', ['roleCode' => 'platform_admin'])->assertForbidden();
        $this->assertDatabaseHas('audit_events', ['action' => 'role.revoke', 'actor_user_id' => $admin->id, 'role_code' => 'audit_reader']);
    }
}
