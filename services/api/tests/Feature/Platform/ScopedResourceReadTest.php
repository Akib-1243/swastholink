<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Read-one operations for the platform registry entries SL-API-030 and SL-API-292.
 *
 * Both are scoped reads: the resource must belong to the object named in the path,
 * and the caller must hold the capability for that object. A caller without the
 * capability must not be able to tell an existing resource from a missing one.
 */
final class ScopedResourceReadTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $outsider;

    private string $org;

    private string $workspace;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->create(['name' => 'Olive Owner', 'email' => 'olive@example.test']);
        $this->outsider = User::factory()->create(['name' => 'Otto Outsider', 'email' => 'otto@example.test']);
        $created = $this->actingAs($this->owner)->withSession(['auth.password_confirmed_at' => now()->timestamp])
            ->postJson('/api/v1/onboarding/organization', ['name' => 'Green Clinic', 'slug' => 'green', 'organizationType' => 'clinic'])->assertCreated();
        $this->org = $created->json('id');
        $this->workspace = $created->json('workspaceId');
    }

    public function test_a_manager_can_read_one_invitation_without_the_address_or_token(): void
    {
        Notification::fake();
        $path = '/api/v1/memberships/invitations';
        $id = $this->postJson($path, ['workspaceId' => $this->workspace, 'email' => 'new@example.test'])->assertAccepted()->json('id');

        $this->getJson($path.'/'.$id)->assertOk()->assertExactJsonStructure([
            'id', 'workspaceId', 'invitedBy', 'status', 'createdAt', 'expiresAt', 'acceptedAt', 'revokedAt',
        ])->assertJsonPath('id', $id)
            ->assertJsonPath('workspaceId', $this->workspace)
            ->assertJsonPath('invitedBy', 'Olive Owner')
            ->assertJsonPath('status', 'open')
            ->assertJsonPath('acceptedAt', null)
            ->assertJsonPath('revokedAt', null)
            ->assertJsonMissingPath('recipientDigest')
            ->assertJsonMissingPath('tokenDigest')
            ->assertJsonMissingPath('email')
            ->assertJsonMissingPath('token');
    }

    public function test_reading_an_invitation_is_scoped_to_the_workspace_that_issued_it(): void
    {
        Notification::fake();
        $path = '/api/v1/memberships/invitations';
        $id = $this->postJson($path, ['workspaceId' => $this->workspace, 'email' => 'new@example.test'])->assertAccepted()->json('id');

        // An outsider manages no workspace, so the invitation stays hidden.
        $this->actingAs($this->outsider)->getJson($path.'/'.$id)->assertNotFound();

        // A platform administrator administers the platform, not this workspace.
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail());
        $this->actingAs($admin)->getJson($path.'/'.$id)->assertNotFound();

        // An inaccessible invitation and an unknown invitation give the same response status.
        $this->actingAs($this->outsider)->getJson($path.'/'.fake()->uuid())->assertNotFound();
        $this->getJson($path.'/'.fake()->uuid())->assertNotFound();
        $this->getJson($path.'/not-a-uuid')->assertNotFound();
    }

    public function test_a_revoked_invitation_remains_readable_to_its_managing_workspace(): void
    {
        Notification::fake();
        $path = '/api/v1/memberships/invitations';
        $id = $this->postJson($path, ['workspaceId' => $this->workspace, 'email' => 'new@example.test'])->assertAccepted()->json('id');
        $this->postJson($path.'/'.$id.'/revoke')->assertNoContent();

        $this->getJson($path.'/'.$id)->assertOk()
            ->assertJsonPath('id', $id)
            ->assertJsonPath('status', 'revoked')
            ->assertJsonPath('acceptedAt', null)
            ->assertJsonStructure(['revokedAt']);
    }

    public function test_a_member_can_read_one_department_inside_its_own_organization(): void
    {
        $path = '/api/v1/platform/organizations/'.$this->org.'/departments';
        $id = $this->postJson($path, ['name' => 'Cardiology', 'code' => 'CARD'])->assertCreated()->json('id');

        $this->getJson($path.'/'.$id)->assertOk()->assertExactJsonStructure([
            'id', 'organizationId', 'name', 'code', 'status',
        ])->assertJsonPath('id', $id)
            ->assertJsonPath('organizationId', $this->org)
            ->assertJsonPath('name', 'Cardiology')
            ->assertJsonPath('code', 'CARD')
            ->assertJsonPath('status', 'active');
    }

    public function test_reading_a_department_is_scoped_to_its_own_organization(): void
    {
        $path = '/api/v1/platform/organizations/'.$this->org.'/departments';
        $id = $this->postJson($path, ['name' => 'Cardiology', 'code' => 'CARD'])->assertCreated()->json('id');

        // A department of another organization is not reachable through this path.
        $other = $this->actingAs($this->outsider)->postJson('/api/v1/onboarding/organization', ['name' => 'Blue Clinic', 'slug' => 'blue', 'organizationType' => 'clinic'])->assertCreated()->json('id');
        $otherDepartment = $this->actingAs($this->outsider)->postJson('/api/v1/platform/organizations/'.$other.'/departments', ['name' => 'Neurology', 'code' => 'NEURO'])->assertCreated()->json('id');

        $this->actingAs($this->outsider)->getJson($path.'/'.$id)->assertForbidden();
        $this->actingAs($this->outsider)->getJson('/api/v1/platform/organizations/'.$other.'/departments/'.$id)->assertNotFound();
        $this->actingAs($this->outsider)->getJson('/api/v1/platform/organizations/'.$other.'/departments/'.$otherDepartment)->assertOk();

        // A department of another organization is not reachable through this path.
        $this->actingAs($this->outsider)->getJson($path.'/'.fake()->uuid())->assertForbidden();
        $this->getJson($path.'/not-a-uuid')->assertNotFound();
        $this->getJson('/api/v1/platform/organizations/'.fake()->uuid().'/departments/'.$id)->assertNotFound();
    }

    public function test_signed_out_requests_are_refused(): void
    {
        $this->app['auth']->forgetGuards();
        $this->flushSession();
        $this->getJson('/api/v1/memberships/invitations/'.fake()->uuid())->assertUnauthorized();
        $this->getJson('/api/v1/platform/organizations/'.fake()->uuid().'/departments/'.fake()->uuid())->assertUnauthorized();
    }
}
