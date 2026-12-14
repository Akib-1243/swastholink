<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_revocation_takes_effect_for_both_list_and_detail_in_the_same_session(): void
    {
        $user = User::factory()->create();
        $workspace = Workspace::query()->create(['owner_user_id' => $user->id, 'name' => 'Synthetic', 'status' => 'active']);
        $member = User::factory()->create();
        $membership = Membership::query()->create(['workspace_id' => $workspace->id, 'user_id' => $member->id, 'status' => 'active', 'joined_at' => now()]);
        $this->actingAs($member)->getJson('/api/v1/workspaces')->assertExactJson([]);
        $this->seed(RoleSeeder::class);
        $membership->roles()->attach(Role::query()->where('code', 'workspace_member')->firstOrFail());
        $this->actingAs($member)->getJson('/api/v1/workspaces')->assertOk()->assertJsonPath('0.id', $workspace->id);
        $membership->update(['status' => 'revoked']);
        $this->getJson('/api/v1/workspaces')->assertOk()->assertExactJson([]);
        $this->getJson('/api/v1/workspaces/'.$workspace->id)->assertForbidden()->assertJsonMissingPath('name');
    }
}
