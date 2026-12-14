<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Notifications\ActionLink;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

final class GovernanceTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $admin;

    private User $member;

    private string $workspace;

    private string $org;

    private const REASON = ['reasonCode' => 'security_review'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->create();
        $this->admin = User::factory()->create();
        $this->member = User::factory()->create();
        $this->admin->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail());
        $created = $this->actingAs($this->owner)->withSession(['auth.password_confirmed_at' => now()->timestamp])
            ->postJson('/api/v1/onboarding/organization', ['name' => 'Example', 'slug' => 'example', 'organizationType' => 'clinic'])->assertCreated();
        $this->workspace = $created->json('workspaceId');
        $this->org = $created->json('id');
    }

    public function test_workspace_bootstrap_replay_is_scoped_and_organization_suspension_blocks_all_dependent_reads(): void
    {
        $org = '/api/v1/platform/organizations/'.$this->org;
        $this->withHeader('Idempotency-Key', 'new-branch')->postJson($org.'/workspaces', ['name' => 'New'])->assertCreated();
        $this->postJson($org.'/workspaces', ['name' => 'New'])->assertCreated()->assertHeader('X-Idempotency-Replayed', 'true');
        $this->assertDatabaseCount('organization_memberships', 1);
        $this->getJson('/api/v1/workspaces')->assertJsonCount(2);
        $this->getJson('/api/v1/identity/participations')->assertJsonCount(1);
        $this->actingAs($this->admin)->getJson($org)->assertForbidden();
        $this->postJson($org.'/suspend', self::REASON)->assertOk();
        $this->postJson($org.'/suspend', self::REASON)->assertConflict();
        $this->actingAs($this->owner)->getJson('/api/v1/workspaces')->assertExactJson([]);
        $this->getJson('/api/v1/auth/session')->assertJsonCount(0, 'memberships');
        $this->postJson($org.'/workspaces', ['name' => 'New'])->assertForbidden();
        $this->actingAs($this->admin)->postJson($org.'/restore', self::REASON)->assertOk();
        $this->actingAs($this->owner)->getJson('/api/v1/workspaces')->assertJsonCount(2);
    }

    public function test_invitation_is_recipient_bound_single_use_and_does_not_restore_revoked_roles(): void
    {
        Notification::fake();
        $path = '/api/v1/memberships/invitations';
        $this->postJson($path, ['workspaceId' => $this->workspace, 'email' => $this->member->email])->assertAccepted()->assertJsonMissingPath('token');
        $token = '';
        Notification::assertSentOnDemand(ActionLink::class, function ($link) use (&$token): bool {
            $token = $link->token;

            return true;
        });
        $this->assertNotSame($token, DB::table('membership_invitations')->value('token_digest'));
        $this->actingAs($this->admin)->postJson($path.'/accept', compact('token'))->assertNotFound();
        $id = $this->actingAs($this->member)->postJson($path.'/accept', compact('token'))->assertCreated()->assertJsonPath('roles', ['workspace_member'])->json('id');
        $this->postJson($path.'/accept', compact('token'))->assertNotFound();
        $this->actingAs($this->owner)->postJson('/api/v1/memberships/'.$id.'/suspend', self::REASON)->assertOk();
        $this->postJson('/api/v1/memberships/'.$id.'/reactivate', self::REASON)->assertOk()->assertJsonPath('roles', []);
        $this->actingAs($this->member)->getJson('/api/v1/workspaces')->assertExactJson([]);
    }

    public function test_owner_continuity_and_account_transitions(): void
    {
        $path = '/api/v1/identity/accounts/';
        $this->postJson($path.$this->member->id.'/suspend', self::REASON)->assertForbidden();
        $this->actingAs($this->admin)->postJson($path.$this->owner->id.'/suspend', self::REASON)->assertConflict();
        $this->postJson($path.$this->member->id.'/suspend', self::REASON)->assertOk();
        $this->postJson($path.$this->member->id.'/restore', self::REASON)->assertOk();
        $this->assertSame(2, $this->member->fresh()->session_epoch);
        $this->assertDatabaseHas('audit_events', ['action' => 'account.restore', 'actor_user_id' => $this->admin->id]);
    }

    public function test_failed_governance_audit_rolls_back_all_bootstrap_records(): void
    {
        AuditEvent::creating(static function (): never {
            throw new \RuntimeException;
        });
        $this->postJson('/api/v1/onboarding/organization', ['name' => 'Failed', 'slug' => 'failed', 'organizationType' => 'clinic'])->assertServerError();
        $this->assertDatabaseCount('organizations', 1);
        $this->assertDatabaseCount('workspaces', 1);
        $this->assertDatabaseCount('memberships', 1);
        $this->assertDatabaseCount('membership_roles', 1);
    }

    public function test_workspace_auditor_cannot_read_other_context_or_personal_events(): void
    {
        $this->getJson('/api/v1/audit-events')->assertForbidden();
        $query = '?workspaceId='.$this->workspace;
        $id = $this->getJson('/api/v1/audit-events'.$query)->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonMissingPath('data.0.actor_user_id')->json('data.0.id');
        $this->getJson('/api/v1/audit-events/'.$id.$query)->assertOk();
        $this->getJson('/api/v1/audit-events'.$query.'&perPage=100')->assertUnprocessable();
        $this->actingAs($this->member)->getJson('/api/v1/audit-events/'.$id.$query)->assertForbidden();
        $this->assertSame(2, AuditEvent::query()->where('action', 'audit.read')->count());
    }

    public function test_corrections_preserve_original_and_ordinary_updates_fail(): void
    {
        $event = AuditEvent::query()->firstOrFail();
        $correction = app(AuditService::class)->correct($event, 'incorrect_target');
        $this->assertSame($event->id, $correction->target_id);
        $this->assertSame($event->action, $event->fresh()->action);
        if (DB::getDriverName() === 'pgsql') {
            $this->expectException(QueryException::class);
            DB::table('audit_events')->where('id', $event->id)->update(['action' => 'changed']);
        }
    }

    public function test_workspace_suspension_revokes_invitations_and_does_not_affect_other_contexts(): void
    {
        Notification::fake();
        $path = '/api/v1/memberships/invitations';
        $payload = ['workspaceId' => $this->workspace, 'email' => $this->member->email];
        $first = $this->postJson($path, $payload)->assertAccepted()->json('id');
        $second = $this->postJson($path, $payload)->assertAccepted()->json('id');
        $this->assertNotSame($first, $second);
        $this->assertNotNull(DB::table('membership_invitations')->where('id', $first)->value('revoked_at'));
        $this->postJson($path.'/'.$second.'/revoke')->assertNoContent();
        $third = $this->postJson($path, $payload)->assertAccepted()->json('id');
        $other = $this->postJson('/api/v1/platform/organizations/'.$this->org.'/workspaces', ['name' => 'Independent'])->assertCreated()->json('id');
        $workspace = '/api/v1/workspaces/'.$this->workspace;
        $this->actingAs($this->admin)->postJson($workspace.'/suspend', self::REASON)->assertOk();
        $this->assertNotNull(DB::table('membership_invitations')->where('id', $third)->value('revoked_at'));
        $this->actingAs($this->owner)->getJson($workspace)->assertForbidden();
        $this->getJson('/api/v1/workspaces')->assertJsonCount(1)->assertJsonPath('0.id', $other);
        $this->actingAs($this->admin)->postJson($workspace.'/restore', self::REASON)->assertOk();
        $this->actingAs($this->owner)->getJson($workspace)->assertOk();
    }

    public function test_expired_invitation_or_delivery_outage_cannot_create_membership(): void
    {
        $payload = ['workspaceId' => $this->workspace, 'email' => $this->member->email];
        $path = '/api/v1/memberships/invitations';
        config(['mail.delivery_enabled' => false]);
        $this->postJson($path, $payload)->assertServiceUnavailable();
        $this->assertDatabaseCount('membership_invitations', 0);
        config(['mail.delivery_enabled' => true]);
        Notification::fake();
        $this->postJson($path, $payload)->assertAccepted();
        $token = '';
        Notification::assertSentOnDemand(ActionLink::class, function ($link) use (&$token): bool {
            $token = $link->token;

            return true;
        });
        $this->travel(8)->days();
        $this->actingAs($this->member)->postJson($path.'/accept', compact('token'))->assertNotFound();
        $this->assertDatabaseCount('memberships', 1);
    }

    public function test_account_directory_is_restricted_and_excludes_credentials(): void
    {
        $path = '/api/v1/identity/accounts';
        $this->getJson($path)->assertForbidden();
        $this->getJson($path.'/'.$this->admin->id)->assertForbidden();
        $this->actingAs($this->admin)->getJson($path.'?perPage=200')->assertOk()->assertJsonPath('meta.perPage', 50)
            ->assertJsonMissingPath('data.0.password')->assertJsonMissingPath('data.0.pending_email');
        $this->getJson($path.'/'.$this->member->id)->assertOk()->assertJsonMissingPath('data.session_epoch');
        $this->postJson($path.'/'.$this->admin->id.'/suspend', self::REASON)->assertForbidden();
        $this->postJson($path.'/'.$this->member->id.'/suspend', ['reasonCode' => 'a private reason'])->assertUnprocessable();
    }

    public function test_invalid_role_reactivation_and_audit_failure_cannot_leave_authority(): void
    {
        $path = '/api/v1/authorization/accounts/'.$this->member->id.'/roles/grant';
        $this->postJson($path, ['workspaceId' => $this->workspace, 'roleCode' => 'workspace_member'])->assertNotFound();
        AuditEvent::creating(static function (): never {
            throw new \RuntimeException;
        });
        $this->actingAs($this->admin)->postJson($path, ['roleCode' => 'audit_reader'])->assertServerError();
        $this->assertFalse($this->member->roles()->exists());
    }

    public function test_workspace_authority_cannot_be_inferred_from_a_header_or_unrelated_workspace(): void
    {
        $other = $this->postJson('/api/v1/platform/organizations/'.$this->org.'/workspaces', ['name' => 'Other'])->assertCreated()->json('id');
        $this->withHeader('X-Workspace-ID', $other)->patchJson('/api/v1/workspaces/'.$this->workspace,
            ['name' => 'Renamed', 'organizationId' => fake()->uuid(), 'status' => 'revoked'])->assertOk()
            ->assertJsonPath('organizationId', $this->org)->assertJsonPath('status', 'active');
        $this->assertDatabaseHas('workspaces', ['id' => $other, 'name' => 'Other']);
        $this->actingAs($this->member)->withHeader('X-Workspace-ID', $this->workspace)
            ->patchJson('/api/v1/workspaces/'.$this->workspace, ['name' => 'Forged'])->assertForbidden();
    }

    public function test_revocation_survives_restoration_and_failed_audit_rolls_back_account_state(): void
    {
        $this->member->roles()->attach(Role::query()->where('code', 'audit_reader')->firstOrFail());
        $path = '/api/v1/identity/accounts/'.$this->member->id;
        $this->actingAs($this->admin)->postJson($path.'/suspend', self::REASON)->assertOk();
        $this->postJson('/api/v1/authorization/accounts/'.$this->member->id.'/roles/revoke', ['roleCode' => 'audit_reader'])->assertNoContent();
        $this->postJson($path.'/restore', self::REASON)->assertOk();
        $this->assertFalse($this->member->roles()->exists());
        $epoch = $this->member->fresh()->session_epoch;
        AuditEvent::creating(static function (): never {
            throw new \RuntimeException;
        });
        $this->postJson($path.'/suspend', self::REASON)->assertServerError();
        $this->assertDatabaseHas('users', ['id' => $this->member->id, 'status' => 'active', 'session_epoch' => $epoch]);
        $this->assertSame(1, AuditEvent::query()->where('action', 'account.suspend')->count());
    }

    public function test_invitation_denial_and_failed_membership_audit_leave_no_authority(): void
    {
        $payload = ['workspaceId' => $this->workspace, 'email' => $this->owner->email];
        $this->actingAs($this->member)->postJson('/api/v1/memberships/invitations', $payload)->assertForbidden();
        $this->assertDatabaseCount('membership_invitations', 0);
        AuditEvent::creating(static function (): never {
            throw new \RuntimeException;
        });
        $this->actingAs($this->owner)->postJson('/api/v1/memberships', [
            'workspaceId' => $this->workspace, 'userId' => (string) $this->member->id, 'roleCode' => 'workspace_member',
        ])->assertServerError();
        $this->assertDatabaseCount('memberships', 1);
        $this->assertDatabaseCount('membership_roles', 1);
    }
}
