<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Locations\Models\Location;
use App\Modules\Platform\MasterData\Models\MasterDataEntry;
use App\Modules\Platform\Memberships\Models\OrganizationInvitation;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The Platform writes and the received-invitation read.
 *
 * These are the Platform operations the registry defines but the server did not
 * serve: adding and changing a location, adding and changing a shared list
 * entry, and listing the invitations addressed to the signed-in account.
 */
final class PlatformSetupWritesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_an_organization_owner_can_add_a_location(): void
    {
        [$user, $organization] = $this->organizationWithMember('workspace_owner');

        $this->as($user)
            ->postJson('/api/v1/platform/locations', [
                'organizationId' => $organization->id,
                'name' => 'Dhanmondi Clinic',
                'addressLine' => 'Road 5, Dhanmondi',
            ])
            ->assertCreated()
            ->assertJsonPath('name', 'Dhanmondi Clinic')
            ->assertJsonPath('status', 'active');

        $this->assertDatabaseHas('locations', ['name' => 'Dhanmondi Clinic']);
    }

    public function test_a_member_without_organization_management_cannot_add_a_location(): void
    {
        [$user, $organization] = $this->organizationWithMember('workspace_member');

        $this->as($user)
            ->postJson('/api/v1/platform/locations', [
                'organizationId' => $organization->id,
                'name' => 'Dhanmondi Clinic',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('locations', ['name' => 'Dhanmondi Clinic']);
    }

    public function test_a_location_needs_a_name_and_an_organization(): void
    {
        [$user, $organization] = $this->organizationWithMember('workspace_owner');

        $this->as($user)
            ->postJson('/api/v1/platform/locations', ['organizationId' => $organization->id])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_an_organization_owner_can_change_a_location(): void
    {
        [$user, $organization] = $this->organizationWithMember('workspace_owner');
        $location = $this->locationFor($organization);

        $this->as($user)
            ->patchJson("/api/v1/platform/locations/{$location->id}", [
                'name' => 'Uttara Clinic',
                'version' => $location->version,
            ])
            ->assertOk()
            ->assertJsonPath('name', 'Uttara Clinic');
    }

    public function test_a_location_change_with_a_stale_version_is_refused(): void
    {
        [$user, $organization] = $this->organizationWithMember('workspace_owner');
        $location = $this->locationFor($organization);

        $this->as($user)
            ->patchJson("/api/v1/platform/locations/{$location->id}", [
                'name' => 'Uttara Clinic',
                'version' => $location->version + 5,
            ])
            ->assertStatus(409);

        $this->assertDatabaseHas('locations', ['id' => $location->id, 'name' => 'Dhanmondi Clinic']);
    }

    public function test_a_location_change_leaves_an_audit_record(): void
    {
        [$user, $organization] = $this->organizationWithMember('workspace_owner');
        $location = $this->locationFor($organization);

        $this->as($user)->patchJson("/api/v1/platform/locations/{$location->id}", [
            'name' => 'Uttara Clinic',
            'version' => $location->version,
        ])->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'location.update',
            'target_type' => 'location',
            'target_id' => $location->id,
        ]);
    }

    public function test_a_catalog_manager_can_add_a_shared_list_entry(): void
    {
        $user = $this->platformAdministrator();

        $this->as($user)
            ->postJson('/api/v1/platform/master-data', [
                'namespace' => 'blood_group',
                'code' => 'o_neg',
                'display' => 'O negative',
                'release' => '2026',
            ])
            ->assertCreated()
            ->assertJsonPath('code', 'O_NEG')
            ->assertJsonPath('display', 'O negative');

        $this->assertDatabaseHas('master_data_entries', ['namespace' => 'blood_group', 'code' => 'O_NEG']);
    }

    public function test_an_account_without_catalog_management_cannot_add_a_shared_list_entry(): void
    {
        $user = User::factory()->create();

        $this->as($user)
            ->postJson('/api/v1/platform/master-data', [
                'namespace' => 'blood_group',
                'code' => 'o_neg',
                'display' => 'O negative',
                'release' => '2026',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('master_data_entries', ['namespace' => 'blood_group']);
    }

    public function test_a_catalog_manager_can_change_a_shared_list_entry(): void
    {
        $user = $this->platformAdministrator();
        $entry = MasterDataEntry::query()->create([
            'namespace' => 'blood_group',
            'code' => 'A_POS',
            'display' => 'A positive',
            'release' => '2026',
            'status' => 'active',
        ]);

        $this->as($user)
            ->patchJson("/api/v1/platform/master-data/{$entry->id}", [
                'display' => 'A positive (updated)',
                'version' => $entry->version,
            ])
            ->assertOk()
            ->assertJsonPath('display', 'A positive (updated)');
    }

    public function test_a_shared_list_entry_change_with_a_stale_version_is_refused(): void
    {
        $user = $this->platformAdministrator();
        $entry = MasterDataEntry::query()->create([
            'namespace' => 'blood_group',
            'code' => 'A_POS',
            'display' => 'A positive',
            'release' => '2026',
            'status' => 'active',
        ]);

        $this->as($user)
            ->patchJson("/api/v1/platform/master-data/{$entry->id}", [
                'display' => 'A positive (updated)',
                'version' => $entry->version + 3,
            ])
            ->assertStatus(409);
    }

    public function test_administrative_areas_are_read_but_not_written(): void
    {
        $user = $this->platformAdministrator();

        $this->as($user)
            ->postJson('/api/v1/platform/master-data', [
                'namespace' => 'administrative_area',
                'code' => 'DHK',
                'display' => 'Dhaka',
                'release' => '2026',
            ])
            ->assertUnprocessable();
    }

    public function test_an_account_reads_the_invitations_addressed_to_it(): void
    {
        $user = User::factory()->create(['email' => 'invitee@example.test']);
        [, , $workspace] = $this->organizationWithMember('workspace_owner');

        OrganizationInvitation::query()->create([
            'workspace_id' => $workspace->id,
            'invited_by' => User::factory()->create()->id,
            'recipient_digest' => OrganizationInvitation::recipientDigest('invitee@example.test'),
            'token_digest' => hash('sha256', 'token-value'),
            'expires_at' => now()->addDays(7),
        ]);

        $this->as($user)
            ->getJson('/api/v1/memberships/invitations/received')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.workspaceId', $workspace->id);
    }

    public function test_an_account_does_not_see_the_invitations_of_another_account(): void
    {
        $user = User::factory()->create(['email' => 'someone@example.test']);
        [, , $workspace] = $this->organizationWithMember('workspace_owner');

        OrganizationInvitation::query()->create([
            'workspace_id' => $workspace->id,
            'invited_by' => User::factory()->create()->id,
            'recipient_digest' => OrganizationInvitation::recipientDigest('invitee@example.test'),
            'token_digest' => hash('sha256', 'other-token'),
            'expires_at' => now()->addDays(7),
        ]);

        $this->as($user)
            ->getJson('/api/v1/memberships/invitations/received')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_the_received_invitations_carry_no_address_or_token(): void
    {
        $user = User::factory()->create(['email' => 'invitee@example.test']);
        [, , $workspace] = $this->organizationWithMember('workspace_owner');

        OrganizationInvitation::query()->create([
            'workspace_id' => $workspace->id,
            'invited_by' => User::factory()->create()->id,
            'recipient_digest' => OrganizationInvitation::recipientDigest('invitee@example.test'),
            'token_digest' => hash('sha256', 'token-value'),
            'expires_at' => now()->addDays(7),
        ]);

        $response = $this->as($user)->getJson('/api/v1/memberships/invitations/received')->assertOk();

        $this->assertArrayNotHasKey('recipientDigest', $response->json('data.0'));
        $this->assertArrayNotHasKey('tokenDigest', $response->json('data.0'));
    }

    private function as(User $user): static
    {
        return $this->actingAs($user->fresh())
            ->withSession(['auth.password_confirmed_at' => now()->timestamp]);
    }

    private function platformAdministrator(): User
    {
        $user = User::factory()->create();
        $role = Role::query()->where('code', 'platform_admin')->first();

        if ($role instanceof Role) {
            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $role->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $user;
    }

    private function locationFor(Organization $organization): Location
    {
        return Location::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Dhanmondi Clinic',
            'status' => 'active',
        ]);
    }

    /**
     * @return array{0: User, 1: Organization, 2: Workspace}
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

        return [$user, $organization, $workspace];
    }
}
