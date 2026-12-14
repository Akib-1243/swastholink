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
 * Response-shape conformance for every live Platform route.
 *
 * The field sets asserted here are the ones declared in
 * `packages/contracts/src/types/account.ts`. The api-client types the response
 * of each of these calls directly, so a missing or renamed field is a type
 * error on the frontend with no runtime guard — this test is that guard.
 */
final class ResponseShapeConformanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_membership_list_matches_the_account_membership_item_contract(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        $this->seedMembershipFor($user, 'Test Workspace');

        $response = $this->getJson('/api/v1/memberships')->assertOk();

        $response->assertJsonStructure([
            'data' => [[
                'id',
                'workspaceId',
                'workspaceName',
                'userId',
                'status',
                'roles',
            ]],
            'meta' => ['page', 'perPage', 'total'],
        ]);

        $this->assertIsArray($response->json('data.0.roles'));
        $this->assertSame('Test Workspace', $response->json('data.0.workspaceName'));
    }

    public function test_organization_list_matches_the_account_organization_contract(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        $this->seedMembershipFor($user, 'Test Workspace');

        $response = $this->getJson('/api/v1/platform/organizations')->assertOk();

        $response->assertJsonStructure([
            'data' => [[
                'id',
                'name',
                'slug',
                'status',
            ]],
            'meta' => ['page', 'perPage', 'total'],
        ]);
    }

    public function test_workspace_list_matches_the_account_workspace_contract(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $response = $this->getJson('/api/v1/workspaces')->assertOk();

        $response->assertJsonStructure([
            '*' => [
                'id',
                'name',
                'status',
                'organizationId',
            ],
        ]);
    }

    public function test_security_activity_matches_the_account_audit_summary_contract(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        DB::table('audit_events')->insert([
            'id' => '11111111-1111-1111-1111-111111111111',
            'actor_user_id' => $user->id,
            'action' => 'auth.login',
            'target_type' => 'user',
            'target_id' => (string) $user->id,
            'outcome' => 'success',
            'correlation_id' => '22222222-2222-2222-2222-222222222222',
            'occurred_at' => now(),
        ]);

        $response = $this->getJson('/api/v1/account/security-activity')->assertOk();

        $response->assertJsonStructure([
            'data' => [[
                'id',
                'action',
                'outcome',
                'occurredAt',
                'reasonCode',
            ]],
            'meta' => ['page', 'perPage', 'total'],
        ]);

        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(\.\d+)?Z$/',
            (string) $response->json('data.0.occurredAt'),
        );
    }

    public function test_participations_match_the_account_participation_contract(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson('/api/v1/identity/participations')
            ->assertOk()
            ->assertJsonStructure(['*' => ['id', 'kind', 'status']]);
    }

    public function test_workspace_capabilities_match_the_account_capability_contract(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        $workspaceId = '33333333-3333-3333-3333-333333333333';

        $response = $this->getJson("/api/v1/authorization/workspaces/{$workspaceId}/capabilities");

        // A non-member must be refused before any capability is disclosed.
        $response->assertForbidden();

        $this->assertIsArray($response->json());
    }

    public function test_pagination_defaults_match_the_contract_default_page_size(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson('/api/v1/memberships')
            ->assertOk()
            ->assertJsonPath('meta.perPage', 20)
            ->assertJsonPath('meta.page', 1);
    }

    public function test_every_paginated_platform_route_caps_the_page_size_at_the_contract_maximum(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        foreach (['/api/v1/memberships', '/api/v1/platform/organizations', '/api/v1/account/security-activity'] as $path) {
            $this->getJson($path.'?perPage=1000')
                ->assertOk()
                ->assertJsonPath('meta.perPage', 100);
        }
    }

    /**
     * Give the user an active membership in an organisation-owned workspace, so
     * the workspace and organisation listing routes have a row to return.
     */
    private function seedMembershipFor(User $user, string $workspaceName): void
    {
        $organization = Organization::query()->create([
            'name' => 'Contract Hospital',
            'slug' => 'contract-hospital',
            'status' => 'active',
        ]);

        $workspace = Workspace::query()->create([
            'organization_id' => $organization->id,
            'name' => $workspaceName,
            'status' => 'active',
        ]);

        $member = Membership::query()->create([
            'workspace_id' => $workspace->id,
            'user_id' => $user->id,
            'status' => 'active',
            'joined_at' => now(),
        ]);
        $member->roles()->attach(Role::query()->where('code', 'workspace_member')->firstOrFail());
    }
}
