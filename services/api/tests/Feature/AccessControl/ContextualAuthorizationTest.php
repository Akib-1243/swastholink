<?php

declare(strict_types=1);

namespace Tests\Feature\AccessControl;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ContextualAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_professional_gains_provider_enter_only_after_independent_verification_approval(): void
    {
        $doctor = User::factory()->create(['email' => 'doc@example.test']);
        $reviewer = User::factory()->create(['email' => 'rev@example.test']);
        $reviewerRole = Role::query()->where('code', 'platform_reviewer')->firstOrFail();
        $reviewer->roles()->attach($reviewerRole->id);

        $this->actingAs($doctor, 'web');
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $profRes = $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/onboarding/professional', [
                'publicName' => 'Dr. Context',
                'professionCode' => 'physician',
                'credential' => [
                    'issuer' => 'BMDC',
                    'credentialType' => 'medical_license',
                    'identifier' => 'SYNTH-CTX-100',
                ],
            ])
            ->assertStatus(201);

        $workspaceId = (string) $profRes->json('workspaceId');
        $vrId = (string) $this->getJson('/api/v1/verification-requests')->assertOk()->json('data.0.id');

        $capsBefore = collect($this->getJson("/api/v1/authorization/workspaces/{$workspaceId}/capabilities")->assertOk()->json())
            ->pluck('code')
            ->all();
        $this->assertNotContains('provider.enter', $capsBefore);

        $this->actingAs($reviewer, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $revCsrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');
        $this->withHeader('X-CSRF-TOKEN', $revCsrf)
            ->postJson("/api/v1/verification-requests/{$vrId}/approve")
            ->assertOk();

        $this->actingAs($doctor, 'web');
        $capsAfter = collect($this->getJson("/api/v1/authorization/workspaces/{$workspaceId}/capabilities")->assertOk()->json())
            ->pluck('code')
            ->all();
        $this->assertContains('provider.enter', $capsAfter);
    }
}
