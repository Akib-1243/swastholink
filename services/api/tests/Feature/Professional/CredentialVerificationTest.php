<?php

declare(strict_types=1);

namespace Tests\Feature\Professional;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\JsonResponse;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

final class CredentialVerificationTest extends TestCase
{
    use RefreshDatabase;

    private const PATH = '/api/v1/verification-requests';

    private User $owner;

    private User $reviewer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->owner = User::factory()->create();
        $this->reviewer = User::factory()->create();
        $this->reviewer->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail()->id);
    }

    public function test_a_subject_has_at_most_one_request_awaiting_review(): void
    {
        $this->enrollProfessional();
        $professional = ['subjectType' => 'professional', 'subjectId' => (string) $this->owner->id];
        $this->postJson(self::PATH, $professional)->assertConflict();

        $this->decide($this->openRequest(), 'reject', 'incomplete')->assertOk();
        $this->signIn($this->owner);
        $this->postJson(self::PATH, $professional)->assertCreated();

        $organization = ['subjectType' => 'organization', 'subjectId' => $this->enrollOrganization()];
        $this->postJson(self::PATH, $organization)->assertConflict();
        $this->assertDatabaseCount('verification_requests', 3);
    }

    public function test_rejecting_a_published_professional_withdraws_publication(): void
    {
        $this->enrollProfessional();
        $this->decide($this->openRequest(), 'approve', 'verified_synthetic')->assertOk();
        $this->assertSame('published', Professional::query()->sole()->publication_status);

        $this->signIn($this->owner);
        $this->postJson(self::PATH, ['subjectType' => 'professional', 'subjectId' => (string) $this->owner->id])->assertCreated();
        $this->decide($this->openRequest(), 'reject', 'expired')->assertOk();

        $this->assertSame('rejected', ProfessionalCredential::query()->sole()->status);
        $this->assertSame('draft', Professional::query()->sole()->publication_status);
    }

    public function test_another_verified_credential_keeps_a_professional_published(): void
    {
        $this->enrollProfessional();
        $professional = Professional::query()->sole();
        $professional->update(['publication_status' => 'published']);
        $professional->credentials()->create([
            'issuer' => 'BMDC', 'credential_type' => 'specialist', 'identifier' => 'SYNTH-2', 'status' => 'verified',
        ]);

        $this->decide($this->openRequest(), 'reject', 'invalid_document')->assertOk();

        $this->assertSame('published', $professional->refresh()->publication_status);
    }

    public function test_rejecting_a_published_organization_withdraws_publication(): void
    {
        $id = $this->enrollOrganization();
        $this->decide($this->openRequest(), 'approve', 'verified_synthetic')->assertOk();
        $this->assertSame('published', HealthcareOrganization::query()->sole()->publication_status);

        $this->signIn($this->owner);
        $this->postJson(self::PATH, ['subjectType' => 'organization', 'subjectId' => $id])->assertCreated();
        $this->decide($this->openRequest(), 'reject', 'policy_violation')->assertOk();

        $this->assertSame('draft', HealthcareOrganization::query()->sole()->publication_status);
    }

    public function test_reason_codes_must_match_the_decision(): void
    {
        $this->enrollProfessional();
        $id = $this->openRequest();

        $this->decide($id, 'approve', 'invalid_document')->assertUnprocessable();
        $this->decide($id, 'reject', 'verified_synthetic')->assertUnprocessable();
        $this->decide($id, 'reject', null)->assertUnprocessable();
        $this->assertSame('submitted', VerificationRequest::query()->sole()->status);
    }

    private function signIn(User $user): void
    {
        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
    }

    private function enrollProfessional(): void
    {
        $this->signIn($this->owner);
        $this->postJson('/api/v1/onboarding/professional', [
            'publicName' => 'Dr. Synthetic',
            'professionCode' => 'physician',
            'credential' => ['issuer' => 'BMDC', 'credentialType' => 'medical_license', 'identifier' => 'SYNTH-1'],
        ])->assertCreated();
    }

    private function enrollOrganization(): string
    {
        $this->signIn($this->owner);
        $this->postJson('/api/v1/onboarding/organization', [
            'name' => 'Synthetic Clinic', 'slug' => 'synthetic-clinic', 'organizationType' => 'clinic',
        ])->assertCreated();

        return HealthcareOrganization::query()->sole()->organization_id;
    }

    private function openRequest(): string
    {
        return VerificationRequest::query()->where('status', 'submitted')->sole()->id;
    }

    /** @return TestResponse<JsonResponse> */
    private function decide(string $id, string $decision, ?string $reason): TestResponse
    {
        $this->signIn($this->reviewer);

        return $this->postJson(self::PATH."/{$id}/{$decision}", $reason === null ? [] : ['reasonCode' => $reason]);
    }
}
