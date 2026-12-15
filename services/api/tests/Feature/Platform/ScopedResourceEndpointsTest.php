<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Acceptance tests for the scoped Platform resource endpoints.
 *
 * These endpoints are part of the documented account API contract
 * (`docs/api/API_CONTRACTS.md`) and were the only
 * documented Platform endpoints the server did not yet serve.
 */
final class ScopedResourceEndpointsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_a_member_can_read_their_organization(): void
    {
        [$user, $organization] = $this->organizationWithMember();

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);

        $this->getJson("/api/v1/platform/organizations/{$organization->id}")
            ->assertOk()
            ->assertJsonPath('id', $organization->id)
            ->assertJsonPath('name', 'Contract Hospital');
    }

    public function test_a_non_member_cannot_read_an_organization(): void
    {
        [, $organization] = $this->organizationWithMember();

        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson("/api/v1/platform/organizations/{$organization->id}")
            ->assertForbidden();
    }

    public function test_an_unknown_organization_is_not_found(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson('/api/v1/platform/organizations/'.fake()->uuid())
            ->assertNotFound();
    }

    public function test_a_non_uuid_organization_identifier_is_not_found(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson('/api/v1/platform/organizations/not-a-uuid')
            ->assertNotFound();
    }

    public function test_an_organization_owner_can_rename_the_organization(): void
    {
        [$user, $organization] = $this->organizationWithMember('workspace_owner');

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->patchJson("/api/v1/platform/organizations/{$organization->id}", ['name' => 'Renamed Hospital'])
            ->assertOk()
            ->assertJsonPath('name', 'Renamed Hospital');
    }

    public function test_a_member_without_ownership_cannot_rename_the_organization(): void
    {
        [$user, $organization] = $this->organizationWithMember('workspace_member');

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->patchJson("/api/v1/platform/organizations/{$organization->id}", ['name' => 'Renamed Hospital'])
            ->assertForbidden();
    }

    public function test_a_member_can_read_their_workspace(): void
    {
        [$user, , $workspace] = $this->organizationWithMember();

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);

        $this->getJson("/api/v1/workspaces/{$workspace->id}")
            ->assertOk()
            ->assertJsonPath('id', $workspace->id);
    }

    public function test_a_non_member_cannot_read_a_workspace(): void
    {
        [, , $workspace] = $this->organizationWithMember();

        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson("/api/v1/workspaces/{$workspace->id}")
            ->assertForbidden();
    }

    public function test_a_workspace_manager_can_rename_the_workspace(): void
    {
        [$user, , $workspace] = $this->organizationWithMember('workspace_owner');

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->patchJson("/api/v1/workspaces/{$workspace->id}", ['name' => 'Renamed Workspace'])
            ->assertOk()
            ->assertJsonPath('name', 'Renamed Workspace');
    }

    public function test_an_update_without_a_name_is_a_validation_error(): void
    {
        [$user, $organization, $workspace] = $this->organizationWithMember('workspace_owner');
        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);

        foreach (["platform/organizations/{$organization->id}", "workspaces/{$workspace->id}"] as $path) {
            $this->patchJson('/api/v1/'.$path, [])->assertUnprocessable()->assertJsonValidationErrors('name');
        }
    }

    public function test_a_member_can_read_their_own_membership(): void
    {
        [$user, , , $membership] = $this->organizationWithMember();

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);

        $this->getJson("/api/v1/memberships/{$membership->id}")
            ->assertOk()
            ->assertJsonPath('id', $membership->id)
            ->assertJsonPath('userId', (string) $user->id);
    }

    public function test_a_member_cannot_read_someone_elses_membership(): void
    {
        [, , , $membership] = $this->organizationWithMember();

        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson("/api/v1/memberships/{$membership->id}")
            ->assertForbidden();
    }

    public function test_a_membership_manager_can_create_a_membership(): void
    {
        [$user, , $workspace] = $this->organizationWithMember('workspace_owner');
        $invitee = User::factory()->create();

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/memberships', [
                'workspaceId' => $workspace->id,
                'userId' => (string) $invitee->id,
                'roleCode' => 'workspace_member',
            ])
            ->assertCreated()
            ->assertJsonPath('userId', (string) $invitee->id)
            ->assertJsonPath('status', 'active');
    }

    public function test_a_member_without_manage_cannot_create_a_membership(): void
    {
        [$user, , $workspace] = $this->organizationWithMember('workspace_member');
        $invitee = User::factory()->create();

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/memberships', [
                'workspaceId' => $workspace->id,
                'userId' => (string) $invitee->id,
                'roleCode' => 'workspace_member',
            ])
            ->assertForbidden();
    }

    public function test_creating_a_membership_rejects_an_unknown_role(): void
    {
        [$user, , $workspace] = $this->organizationWithMember('workspace_owner');
        $invitee = User::factory()->create();

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/memberships', [
                'workspaceId' => $workspace->id,
                'userId' => (string) $invitee->id,
                'roleCode' => 'no_such_role',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('roleCode');
    }

    public function test_membership_manager_cannot_assign_a_platform_role(): void
    {
        [$owner, , $workspace] = $this->organizationWithMember('workspace_owner');
        $invitee = User::factory()->create();
        $this->actingAs($owner)->withSession(['auth.password_confirmed_at' => now()->timestamp])->postJson('/api/v1/memberships', [
            'workspaceId' => $workspace->id,
            'userId' => (string) $invitee->id,
            'roleCode' => 'platform_admin',
        ])->assertUnprocessable()->assertJsonValidationErrors('roleCode');
        $this->assertDatabaseMissing('memberships', ['user_id' => $invitee->id]);
    }

    public function test_creating_a_membership_never_grants_a_platform_scope_role(): void
    {
        [$user, , $workspace] = $this->organizationWithMember('workspace_owner');
        $invitee = User::factory()->create();

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/memberships', [
                'workspaceId' => $workspace->id,
                'userId' => (string) $invitee->id,
                'roleCode' => 'workspace_member',
            ])
            ->assertCreated();

        // The role must be attached at membership scope only, never in user_roles.
        $this->assertSame(0, DB::table('user_roles')->where('user_id', $invitee->id)->count());
    }

    /**
     * @return array{0: User, 1: Organization, 2: Workspace, 3: Membership}
     */
    private function organizationWithMember(string $roleCode = 'workspace_member'): array
    {
        $organization = Organization::query()->create([
            'name' => 'Contract Hospital',
            'slug' => 'contract-hospital-'.fake()->unique()->slug(4),
            'status' => 'active',
        ]);

        $workspace = Workspace::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Contract Workspace',
            'status' => 'active',
        ]);

        $user = User::factory()->create();

        $membership = Membership::query()->create([
            'workspace_id' => $workspace->id,
            'user_id' => $user->id,
            'status' => 'active',
            'joined_at' => now(),
        ]);

        $role = Role::query()->where('code', $roleCode)->first();

        if ($role instanceof Role) {
            DB::table('membership_roles')->insert([
                'membership_id' => $membership->id,
                'role_id' => $role->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return [$user, $organization, $workspace, $membership];
    }
}
