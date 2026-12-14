<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CrossTenantAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_user_cannot_read_foreign_workspace_capabilities_or_foreign_verification_request(): void
    {
        $owner = User::factory()->create(['email' => 'owner@example.test']);
        $outsider = User::factory()->create(['email' => 'outsider@example.test']);

        $this->actingAs($owner, 'web');
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $orgRes = $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/onboarding/organization', [
                'name' => 'Tenant Alpha Clinic',
                'slug' => 'tenant-alpha-clinic',
                'organizationType' => 'clinic',
            ])
            ->assertStatus(201);

        $workspaceId = (string) $orgRes->json('workspaceId');
        $vrId = (string) $this->getJson('/api/v1/verification-requests')->assertOk()->json('data.0.id');

        $this->actingAs($outsider, 'web');

        $this->getJson("/api/v1/authorization/workspaces/{$workspaceId}/capabilities")
            ->assertStatus(403);

        $this->getJson("/api/v1/verification-requests/{$vrId}")
            ->assertStatus(404);
    }
}
