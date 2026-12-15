<?php

declare(strict_types=1);

namespace Tests\Feature\AccessControl;

use App\Modules\Platform\Authorization\Jobs\ExpireTemporaryAccessGrants;
use App\Modules\Platform\Authorization\Models\TemporaryAccessGrant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class TemporaryAccessTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    private const string PATH = '/api/v1/authorization/temporary-access';

    /** @param array<string, mixed> $change */
    private function body(array $change = []): array
    {
        return [...['workspaceId' => $this->workspace, 'userId' => $this->member->id, 'capabilityCode' => 'audit.read.workspace',
            'reasonCode' => 'security_review', 'durationHours' => 2], ...$change];
    }

    public function test_lent_access_works_until_it_expires(): void
    {
        $audit = '/api/v1/audit-events?workspaceId='.$this->workspace;
        $this->as($this->member)->getJson($audit)->assertForbidden();
        $this->as($this->owner)->postJson(self::PATH, $this->body())->assertCreated()->assertJsonPath('status', 'active');
        $this->postJson(self::PATH, $this->body())->assertConflict();
        $this->as($this->member)->getJson($audit)->assertOk();

        $this->travel(3)->hours();
        $this->as($this->member)->getJson($audit)->assertForbidden();
        $this->as($this->owner)->getJson(self::PATH.'?workspaceId='.$this->workspace)->assertOk()->assertJsonPath('data.0.status', 'expired');
        (new ExpireTemporaryAccessGrants)->handle();
        $this->assertNotNull(TemporaryAccessGrant::query()->sole()->ended_at);
        $this->assertNull(TemporaryAccessGrant::query()->sole()->ended_by);
    }

    public function test_it_can_be_ended_early_by_a_manager_only(): void
    {
        $id = $this->as($this->owner)->postJson(self::PATH, $this->body())->json('id');
        $this->as($this->member)->postJson(self::PATH."/{$id}/revoke")->assertForbidden();
        $this->as($this->owner)->postJson(self::PATH."/{$id}/revoke")->assertNoContent();
        $this->postJson(self::PATH."/{$id}/revoke")->assertNotFound();
        $this->as($this->member)->getJson('/api/v1/audit-events?workspaceId='.$this->workspace)->assertForbidden();
        $this->assertDatabaseHas('audit_events', ['action' => 'temporary_access.revoke', 'workspace_id' => $this->workspace]);
    }

    public function test_losing_the_membership_ends_lent_access_for_good(): void
    {
        $this->as($this->owner)->postJson(self::PATH, $this->body())->assertCreated();
        $this->postJson("/api/v1/memberships/{$this->membership}/suspend", ['reasonCode' => 'administrative'])->assertOk();
        $this->assertSame('revoked', TemporaryAccessGrant::query()->sole()->status()->value);
    }

    public function test_powerful_permissions_outsiders_and_self_service_are_refused(): void
    {
        foreach (['membership.manage', 'organization.manage', 'provider.enter', 'admin.enter', 'role.manage'] as $code) {
            $this->as($this->owner)->postJson(self::PATH, $this->body(['capabilityCode' => $code]))->assertForbidden();
        }
        $this->postJson(self::PATH, $this->body(['userId' => $this->owner->id]))->assertForbidden();
        $this->postJson(self::PATH, $this->body(['userId' => $this->outsider->id]))->assertNotFound();
        $this->postJson(self::PATH, $this->body(['durationHours' => 169]))->assertUnprocessable();
        foreach ([$this->member, $this->outsider, $this->admin] as $user) {
            $this->as($user)->postJson(self::PATH, $this->body(['userId' => $this->owner->id]))->assertForbidden();
            $this->getJson(self::PATH.'?workspaceId='.$this->workspace)->assertForbidden();
        }
        $this->assertDatabaseCount('temporary_access_grants', 0);
    }
}
