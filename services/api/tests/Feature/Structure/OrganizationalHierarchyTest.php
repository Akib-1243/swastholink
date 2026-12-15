<?php

declare(strict_types=1);

namespace Tests\Feature\Structure;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class OrganizationalHierarchyTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    public function test_members_read_departments_and_only_managers_change_them(): void
    {
        $path = '/api/v1/platform/organizations/'.$this->org.'/departments';
        $id = $this->as($this->owner)->postJson($path, ['name' => 'Cardiology', 'code' => 'card'])->assertCreated()->assertJsonPath('code', 'CARD')->json('id');
        $this->postJson($path, ['name' => 'Copy', 'code' => 'CARD'])->assertUnprocessable();
        $this->as($this->member)->getJson($path)->assertOk()->assertJsonCount(1, 'data');
        foreach ([$this->member, $this->outsider, $this->admin] as $user) {
            $this->as($user)->postJson($path, ['name' => 'X', 'code' => 'CARD'])->assertForbidden();
            $this->patchJson($path.'/'.$id, ['name' => 'X'])->assertForbidden();
        }
        $this->as($this->outsider)->getJson($path)->assertForbidden();
        $this->as($this->owner)->patchJson($path.'/'.$id, ['status' => 'inactive', 'code' => 'CARD'])->assertOk()
            ->assertJsonPath('status', 'inactive')->assertJsonPath('name', 'Cardiology');
        $this->assertDatabaseHas('audit_events', ['action' => 'department.update', 'target_id' => $id]);
    }

    public function test_a_department_cannot_be_changed_through_another_organization(): void
    {
        $id = $this->as($this->owner)->postJson('/api/v1/platform/organizations/'.$this->org.'/departments', ['name' => 'Cardiology', 'code' => 'CARD'])->json('id');
        $other = $this->as($this->outsider)->postJson('/api/v1/onboarding/organization',
            ['name' => 'Other', 'slug' => 'other', 'organizationType' => 'clinic'])->assertCreated()->json('id');
        $this->patchJson("/api/v1/platform/organizations/{$other}/departments/{$id}", ['name' => 'Taken'])->assertNotFound();
        $this->postJson("/api/v1/platform/organizations/{$other}/departments", ['name' => 'Cardiology', 'code' => 'CARD'])->assertCreated();
    }

    public function test_the_structure_shows_sister_workspaces_to_managers_only(): void
    {
        $this->as($this->owner)->postJson('/api/v1/platform/organizations/'.$this->org.'/workspaces', ['name' => 'Second'])->assertCreated();
        $path = '/api/v1/workspaces/'.$this->workspace.'/operating-structure';
        $this->getJson($path)->assertOk()->assertJsonCount(2, 'workspaces')->assertJsonPath('organization.id', $this->org)->assertJsonPath('workspaces.0.memberCount', 2);
        $this->as($this->member)->getJson($path)->assertOk()->assertJsonCount(1, 'workspaces')->assertJsonPath('workspaces.0.isCurrent', true);
        $this->as($this->outsider)->getJson($path)->assertForbidden();
        $this->as($this->admin)->getJson($path)->assertForbidden();
    }
}
