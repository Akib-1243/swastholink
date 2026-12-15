<?php

declare(strict_types=1);

namespace Tests\Feature\AccessControl;

use App\Modules\Platform\Authorization\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class RolePermissionTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    private function change(string $change, string $role, string $permission, int $exit): void
    {
        $this->artisan('authorization:permission', compact('change', 'role') + ['capability' => $permission])->assertExitCode($exit);
    }

    public function test_the_catalogue_is_for_administrators_and_follows_changes(): void
    {
        $path = '/api/v1/authorization/permissions';
        $this->as($this->owner)->getJson($path)->assertForbidden();
        $roles = collect($this->as($this->admin)->getJson($path)->assertOk()->json('roles'));
        $this->assertNotContains('audit.read.workspace', $roles->firstWhere('code', 'clinician')['capabilities']);

        $this->change('grant', 'clinician', 'audit.read.workspace', 0);
        $roles = collect($this->getJson($path)->json('roles'));
        $this->assertContains('audit.read.workspace', $roles->firstWhere('code', 'clinician')['capabilities']);
        $this->assertDatabaseHas('audit_events', ['action' => 'permission.grant', 'role_code' => 'clinician']);
        $this->change('revoke', 'clinician', 'audit.read.workspace', 0);
        $this->assertDatabaseHas('audit_events', ['action' => 'permission.revoke', 'role_code' => 'clinician']);
    }

    public function test_unsafe_changes_are_refused(): void
    {
        $this->change('revoke', 'platform_admin', 'role.manage', 1);
        $this->change('revoke', 'workspace_owner', 'membership.manage', 1);
        $this->change('grant', 'clinician', 'role.manage', 1);
        $this->change('grant', 'audit_reader', 'workspace.manage', 1);
        $this->change('grant', 'clinician', 'workspace.read', 1);
        $this->change('grant', 'nobody', 'workspace.read', 1);
        $this->change('delete', 'clinician', 'workspace.read', 1);
        $this->assertDatabaseMissing('audit_events', ['action' => 'permission.grant']);
        $this->assertTrue(Role::query()->where('code', 'platform_admin')->whereHas('capabilities', fn ($q) => $q->where('code', 'role.manage'))->exists());
    }
}
