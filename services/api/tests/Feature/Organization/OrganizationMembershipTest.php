<?php

declare(strict_types=1);

namespace Tests\Feature\Organization;

use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;
use App\Modules\Platform\Memberships\Jobs\ExpireOrganizationInvitations;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Models\OrganizationInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class OrganizationMembershipTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    public function test_ownership_moves_to_a_member_in_every_owned_workspace(): void
    {
        $second = $this->as($this->owner)->postJson('/api/v1/platform/organizations/'.$this->org.'/workspaces', ['name' => 'Second'])->assertCreated()->json('id');
        $path = '/api/v1/platform/organizations/'.$this->org.'/transfer';
        $body = ['userId' => $this->member->id, 'reasonCode' => 'role_change'];
        $this->as($this->member)->postJson($path, $body)->assertForbidden();
        $this->as($this->admin)->postJson($path, $body)->assertForbidden();
        $this->as($this->owner)->postJson($path, [...$body, 'userId' => $this->outsider->id])->assertConflict();
        $this->postJson($path, [...$body, 'userId' => $this->owner->id])->assertConflict();
        $this->postJson($path, $body)->assertOk();

        foreach ([$this->workspace, $second] as $workspace) {
            $this->assertContains('workspace_owner', $this->roles($workspace, $this->member->id));
            $this->assertSame(['workspace_member'], $this->roles($workspace, $this->owner->id));
        }
        $this->postJson($path, $body)->assertForbidden();
        $this->as($this->member)->patchJson('/api/v1/platform/organizations/'.$this->org, ['name' => 'Renamed'])->assertOk();
        $this->assertDatabaseHas('audit_events', ['action' => 'organization.transfer', 'target_id' => $this->org]);
    }

    public function test_a_transfer_changes_nothing_when_one_workspace_blocks_it(): void
    {
        $second = $this->as($this->owner)->postJson('/api/v1/platform/organizations/'.$this->org.'/workspaces', ['name' => 'Second'])->json('id');
        Membership::query()->create(['workspace_id' => $second, 'user_id' => $this->member->id, 'status' => 'suspended']);
        $this->postJson('/api/v1/platform/organizations/'.$this->org.'/transfer', ['userId' => $this->member->id, 'reasonCode' => 'role_change'])->assertConflict();
        $this->assertSame(['workspace_owner'], $this->roles($this->workspace, $this->owner->id));
        $this->assertSame(['workspace_member'], $this->roles($this->workspace, $this->member->id));
    }

    public function test_members_hear_about_changes_made_by_others_but_not_their_own(): void
    {
        Notification::assertSentToTimes($this->member, SecurityAlertNotification::class, 1);
        $this->as($this->member)->postJson("/api/v1/memberships/{$this->membership}/leave", ['reasonCode' => 'user_request'])->assertOk();
        Notification::assertSentToTimes($this->member, SecurityAlertNotification::class, 1);
    }

    public function test_expired_invitations_are_closed(): void
    {
        $this->as($this->owner)->postJson('/api/v1/memberships/invitations', ['workspaceId' => $this->workspace, 'email' => 'new@example.test'])->assertAccepted();
        (new ExpireOrganizationInvitations)->handle();
        $this->assertNull(OrganizationInvitation::query()->sole()->revoked_at);
        $this->travel(8)->days();
        (new ExpireOrganizationInvitations)->handle();
        $this->assertNotNull(OrganizationInvitation::query()->sole()->revoked_at);
    }

    /** @return list<string> */
    private function roles(string $workspace, string $user): array
    {
        return Membership::query()->where('workspace_id', $workspace)->where('user_id', $user)->sole()->roles->pluck('code')->sort()->values()->all();
    }
}
