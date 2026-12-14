<?php

declare(strict_types=1);

namespace Tests\Feature\Identity;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AccountLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_patient_professional_and_organization_onboarding_and_verification_workflow(): void
    {
        $user = User::factory()->create(['email' => 'onboard@example.test']);
        $reviewer = User::factory()->create(['email' => 'reviewer@example.test']);
        $adminRole = Role::query()->where('code', 'platform_admin')->firstOrFail();
        $reviewer->roles()->attach($adminRole->id);

        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        // 1. Patient enrollment + duplicate 409
        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/onboarding/patient', [
                'displayName' => 'Tariq Hasan',
                'birthDate' => '1994-05-12',
                'administrativeGender' => 'male',
            ])
            ->assertStatus(201)
            ->assertJsonPath('kind', 'patient');

        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson('/api/v1/onboarding/patient', ['displayName' => 'Tariq Hasan'])
            ->assertStatus(409);

        // 2. Professional enrollment
        $profRes = $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson('/api/v1/onboarding/professional', [
                'publicName' => 'Dr. Tariq Hasan',
                'professionCode' => 'physician',
                'credential' => [
                    'issuer' => 'BMDC',
                    'credentialType' => 'medical_license',
                    'identifier' => 'SYNTH-BMDC-001',
                ],
            ])
            ->assertStatus(201)
            ->assertJsonPath('kind', 'professional');

        $workspaceId = (string) $profRes->json('workspaceId');
        $this->assertNotSame('', $workspaceId);

        // 3. Organization enrollment
        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson('/api/v1/onboarding/organization', [
                'name' => 'Dhaka Care Clinic',
                'slug' => 'dhaka-care-clinic',
                'organizationType' => 'clinic',
                'facility' => ['name' => 'Dhanmondi Branch', 'city' => 'Dhaka'],
            ])
            ->assertStatus(201)
            ->assertJsonPath('kind', 'organization');

        // 4. Participations, capabilities, organizations, workspaces, memberships
        $this->getJson('/api/v1/identity/participations')->assertOk()->assertJsonCount(3);
        $this->getJson('/api/v1/authorization/capabilities')->assertOk();
        $this->getJson("/api/v1/authorization/workspaces/{$workspaceId}/capabilities")->assertOk();
        $this->getJson('/api/v1/platform/organizations')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson('/api/v1/workspaces')->assertOk()->assertJsonCount(2);

        $memberships = $this->getJson('/api/v1/memberships')->assertOk()->json('data');
        $firstMembershipId = (string) $memberships[0]['id'];

        // Last-owner revocation must return 409
        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson("/api/v1/memberships/{$firstMembershipId}/revoke", ['reasonCode' => 'cleanup'])
            ->assertStatus(409);

        // 5. Verification request: self-approval forbidden (403)
        $requests = $this->getJson('/api/v1/verification-requests')->assertOk()->json('data');
        $vrId = (string) $requests[0]['id'];

        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson("/api/v1/verification-requests/{$vrId}/approve")
            ->assertStatus(403);

        // Non-admin cannot read platform audit events
        $this->getJson('/api/v1/audit-events')->assertStatus(403);

        // 6. Authorized reviewer approves -> second approval returns 409
        $this->actingAs($reviewer, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
        $reviewerCsrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $reviewerCsrf)
            ->postJson("/api/v1/verification-requests/{$vrId}/approve", ['reasonCode' => 'verified_synthetic'])
            ->assertOk()
            ->assertJsonPath('status', 'approved');

        $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson("/api/v1/verification-requests/{$vrId}/approve")
            ->assertStatus(409);

        // Reviewer with platform_admin can read audit events
        $this->getJson('/api/v1/audit-events')->assertOk()->assertJsonStructure(['data', 'meta']);
    }

    public function test_unverified_user_cannot_onboard_and_pending_professional_lacks_provider_enter_until_approved(): void
    {
        $unverified = User::factory()->unverified()->create(['email' => 'unverified@example.test']);
        $this->actingAs($unverified, 'web');
        $csrf = (string) $this->getJson('/api/v1/auth/csrf')->json('token');

        $this->withHeader('X-CSRF-TOKEN', $csrf)
            ->postJson('/api/v1/onboarding/patient', ['displayName' => 'Blocked Patient'])
            ->assertStatus(403);

        $unverified->markEmailAsVerified();

        $prof = $this->withHeader('X-CSRF-TOKEN', (string) session()->token())
            ->postJson('/api/v1/onboarding/professional', [
                'publicName' => 'Dr. Pending',
                'professionCode' => 'physician',
                'credential' => [
                    'issuer' => 'BMDC',
                    'credentialType' => 'medical_license',
                    'identifier' => 'SYNTH-PENDING-01',
                ],
            ])
            ->assertStatus(201);

        $wsId = (string) $prof->json('workspaceId');
        $capsBefore = collect($this->getJson("/api/v1/authorization/workspaces/{$wsId}/capabilities")->assertOk()->json())
            ->pluck('code')
            ->all();

        $this->assertNotContains('provider.enter', $capsBefore);
    }
}
