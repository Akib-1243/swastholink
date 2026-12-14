<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class PrivilegeEscalationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_non_admin_cannot_read_audit_events_and_reviewer_cannot_self_approve(): void
    {
        $reviewer = User::factory()->create(['email' => 'selfrev@example.test']);
        $role = Role::query()->where('code', 'platform_reviewer')->firstOrFail();
        $reviewer->roles()->attach($role->id);

        $this->actingAs($reviewer, 'web');
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        // platform_reviewer does not have audit.read.scoped
        $this->getJson('/api/v1/audit-events')->assertStatus(403);

        // Reviewer submits own org verification and attempts self-approval -> 403
        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/onboarding/organization', [
                'name' => 'Self Review Clinic',
                'slug' => 'self-review-clinic',
                'organizationType' => 'clinic',
            ])
            ->assertStatus(201);

        $vrId = (string) $this->getJson('/api/v1/verification-requests')->assertOk()->json('data.0.id');

        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson("/api/v1/verification-requests/{$vrId}/approve")
            ->assertStatus(403);
    }
}
