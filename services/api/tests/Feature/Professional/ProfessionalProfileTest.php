<?php

declare(strict_types=1);

namespace Tests\Feature\Professional;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\JsonResponse;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

final class ProfessionalProfileTest extends TestCase
{
    use RefreshDatabase;

    private const PROFILES = '/api/v1/professionals';

    private const CREDENTIALS = '/api/v1/professional-credentials';

    private const LICENCE = ['issuer' => 'BMDC', 'credentialType' => 'medical_license', 'identifier' => 'SYNTH-1'];

    private User $doctor;

    private User $patient;

    private User $reviewer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->doctor = User::factory()->create();
        $this->patient = User::factory()->create();
        $this->reviewer = User::factory()->create();
        $this->reviewer->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail());
    }

    public function test_a_profile_becomes_visible_only_after_its_credential_is_approved(): void
    {
        $id = $this->createProfile($this->doctor);
        $this->assertSame(1, $this->doctor->memberships()->count(), 'The profile comes with a practice workspace.');
        $this->postJson(self::PROFILES, ['publicName' => 'Again', 'professionCode' => 'nurse'])->assertConflict();

        $this->signIn($this->patient);
        $this->getJson(self::PROFILES)->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PROFILES."/{$id}")->assertNotFound();

        $this->signIn($this->doctor);
        $credential = $this->postJson(self::CREDENTIALS, self::LICENCE)->assertCreated()->assertJsonPath('status', 'unverified')->json('id');
        $this->assertDatabaseCount('verification_requests', 0);
        $this->postJson(self::CREDENTIALS."/{$credential}/submit")->assertOk()->assertJsonPath('status', 'pending');
        $this->postJson(self::CREDENTIALS."/{$credential}/submit")->assertConflict();
        $this->assertSame($credential, VerificationRequest::query()->sole()->professional_credential_id);
        $this->decide('approve')->assertOk();

        $this->signIn($this->patient);
        $this->getJson(self::PROFILES.'?search=synth&professionCode=physician')->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.verified', true)->assertJsonPath('data.0.isMine', false)->assertJsonMissingPath('data.0.userId');
        $this->getJson(self::PROFILES."/{$id}")->assertOk()->assertJsonPath('publicationStatus', 'published');
    }

    public function test_the_owner_chooses_specialties_but_cannot_publish_or_rename_after_review(): void
    {
        $id = $this->createProfile($this->doctor);
        $specialty = Specialty::query()->create(['code' => 'ENT', 'name' => 'ENT', 'slug' => 'ent']);
        $retired = Specialty::query()->create(['code' => 'OLD', 'name' => 'Old', 'slug' => 'old', 'status' => 'inactive']);

        $this->patchJson(self::PROFILES."/{$id}", ['publicName' => 'Dr. New', 'specialtyIds' => [$specialty->id], 'publicationStatus' => 'published', 'version' => 1])
            ->assertOk()->assertJson(['publicName' => 'Dr. New', 'publicationStatus' => 'draft', 'version' => 2])->assertJsonPath('specialties.0.code', 'ENT');
        $this->patchJson(self::PROFILES."/{$id}", ['specialtyIds' => [$retired->id], 'version' => 2])->assertUnprocessable();
        $this->patchJson(self::PROFILES."/{$id}", ['publicName' => 'Stale', 'version' => 1])->assertConflict();

        $this->submitLicence();
        $this->patchJson(self::PROFILES."/{$id}", ['publicName' => 'Dr. Famous', 'version' => 2])->assertConflict();
        $this->decide('approve')->assertOk();
        $this->signIn($this->doctor);
        $this->patchJson(self::PROFILES."/{$id}", ['professionCode' => 'dentist', 'version' => 2])->assertConflict();
        $this->assertSame(['Dr. New', 'physician', 2], array_values(Professional::query()->sole()->only(['public_name', 'profession_code', 'version'])));
        $this->patchJson(self::PROFILES."/{$id}", ['specialtyIds' => [], 'version' => 2])->assertOk()->assertJsonPath('specialties', []);

        $this->signIn($this->patient);
        $this->patchJson(self::PROFILES."/{$id}", ['specialtyIds' => [], 'version' => 3])->assertForbidden();
    }

    public function test_an_expired_or_suspended_professional_is_hidden_at_once(): void
    {
        $id = $this->createProfile($this->doctor);
        $this->submitLicence(['expiresOn' => now()->addDays(10)->toDateString()]);
        $this->decide('approve')->assertOk();

        $this->signIn($this->patient);
        $this->getJson(self::PROFILES."/{$id}")->assertOk();
        $this->travel(10)->days();
        $this->signIn($this->patient);
        $this->getJson(self::PROFILES."/{$id}")->assertOk();
        $this->travel(1)->days();
        $this->signIn($this->patient);
        $this->getJson(self::PROFILES."/{$id}")->assertNotFound();
        $this->signIn($this->doctor);
        $this->getJson(self::PROFILES."/{$id}")->assertOk()->assertJsonPath('verified', false);
        $this->getJson(self::CREDENTIALS)->assertOk()->assertJsonPath('data.0.expired', true);

        ProfessionalCredential::query()->sole()->update(['expires_on' => null]);
        $this->doctor->update(['status' => 'suspended']);
        $this->signIn($this->patient);
        $this->getJson(self::PROFILES)->assertOk()->assertJsonPath('meta.total', 0);
    }

    public function test_credentials_stay_private_and_only_one_claim_is_verified(): void
    {
        $this->createProfile($this->doctor);
        $first = $this->submitLicence();
        $this->postJson(self::CREDENTIALS, self::LICENCE)->assertConflict();
        $this->decide('approve')->assertOk();

        $this->createProfile($this->patient, 'Dr. Copy');
        $this->getJson(self::CREDENTIALS."/{$first}")->assertNotFound();
        $this->postJson(self::CREDENTIALS."/{$first}/submit")->assertNotFound();
        $this->submitLicence(['identifier' => 'synth-1']);
        $this->decide('approve')->assertConflict();
        $this->assertSame(1, ProfessionalCredential::query()->where('status', 'verified')->count());
        $this->decide('reject', 'duplicate')->assertOk();
        $this->assertSame('draft', Professional::query()->where('public_name', 'Dr. Copy')->sole()->publication_status);

        $this->signIn($this->reviewer);
        $this->postJson(self::CREDENTIALS, self::LICENCE)->assertForbidden();
        $this->signIn($this->doctor);
        $this->postJson(self::CREDENTIALS, [...self::LICENCE, 'identifier' => 'X', 'expiresOn' => now()->subDay()->toDateString()])->assertUnprocessable();
    }

    public function test_a_rejected_credential_can_be_sent_again(): void
    {
        $this->createProfile($this->doctor);
        $id = $this->submitLicence();
        $this->decide('reject', 'incomplete')->assertOk();

        $this->signIn($this->doctor);
        $this->getJson(self::CREDENTIALS.'?status=rejected')->assertOk()->assertJsonPath('data.0.id', $id);
        $this->postJson(self::CREDENTIALS."/{$id}/submit")->assertOk()->assertJsonPath('status', 'pending');
    }

    private function createProfile(User $user, string $name = 'Dr. Synthetic'): string
    {
        $this->signIn($user);

        return $this->postJson(self::PROFILES, ['publicName' => $name, 'professionCode' => 'physician'])->assertCreated()
            ->assertJson(['publicationStatus' => 'draft', 'verified' => false, 'isMine' => true])->json('id');
    }

    /** @param array<string, string> $changes */
    private function submitLicence(array $changes = []): string
    {
        $id = $this->postJson(self::CREDENTIALS, [...self::LICENCE, ...$changes])->assertCreated()->json('id');
        $this->postJson(self::CREDENTIALS."/{$id}/submit")->assertOk();

        return $id;
    }

    /** @return TestResponse<JsonResponse> */
    private function decide(string $decision, string $reason = 'verified_synthetic'): TestResponse
    {
        $this->signIn($this->reviewer);
        $id = VerificationRequest::query()->where('status', 'submitted')->sole()->id;

        return $this->postJson("/api/v1/verification-requests/{$id}/{$decision}", ['reasonCode' => $reason]);
    }

    private function signIn(User $user): void
    {
        $this->actingAs($user->fresh(), 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
    }
}
