<?php

declare(strict_types=1);

namespace Tests\Feature\Provider;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class ProviderRegistrationTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    private const ORGANIZATIONS = '/api/v1/healthcare-organizations';

    private const FACILITIES = '/api/v1/healthcare-facilities';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->createScenario();
    }

    public function test_an_owner_adds_a_healthcare_profile_to_a_plain_organization(): void
    {
        $organization = $this->as($this->outsider)->postJson('/api/v1/platform/organizations', ['name' => 'Blue Lab', 'slug' => 'blue'])
            ->assertCreated()->assertJsonPath('slug', 'blue')->json('id');
        $this->postJson('/api/v1/platform/organizations', ['name' => 'Blue Lab', 'slug' => 'blue'])->assertUnprocessable();

        $body = ['organizationId' => $organization, 'organizationType' => 'diagnostic_center'];
        $this->as($this->owner)->postJson(self::ORGANIZATIONS, $body)->assertForbidden();
        $this->as($this->outsider)->postJson(self::ORGANIZATIONS, $body)->assertCreated()
            ->assertJson(['name' => 'Blue Lab', 'slug' => 'blue', 'publicationStatus' => 'draft', 'version' => 1]);
        $this->postJson(self::ORGANIZATIONS, $body)->assertConflict();
        $this->postJson(self::ORGANIZATIONS, ['organizationId' => 'wrong', 'organizationType' => 'clinic'])->assertUnprocessable();
    }

    public function test_an_organization_is_private_until_approved_and_its_type_is_then_fixed(): void
    {
        $id = $this->profile()->id;
        $this->as($this->member)->getJson(self::ORGANIZATIONS.'?mine=true')->assertOk()->assertJsonPath('data.0.id', $id);
        $this->as($this->outsider)->getJson(self::ORGANIZATIONS)->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::ORGANIZATIONS."/{$id}")->assertNotFound();
        $this->patchJson(self::ORGANIZATIONS."/{$id}", ['organizationType' => 'hospital', 'version' => 1])->assertNotFound();

        $this->as($this->owner)->patchJson(self::ORGANIZATIONS."/{$id}", ['organizationType' => 'hospital', 'version' => 1])->assertConflict();
        $review = VerificationRequest::query()->sole()->id;
        $this->as($this->admin)->postJson("/api/v1/verification-requests/{$review}/reject", ['reasonCode' => 'incomplete'])->assertOk();
        $this->as($this->member)->patchJson(self::ORGANIZATIONS."/{$id}", ['organizationType' => 'hospital', 'version' => 1])->assertForbidden();
        $this->as($this->owner)->patchJson(self::ORGANIZATIONS."/{$id}", ['organizationType' => 'hospital', 'version' => 1])
            ->assertOk()->assertJson(['organizationType' => 'hospital', 'version' => 2]);

        $this->publish();
        $this->patchJson(self::ORGANIZATIONS."/{$id}", ['organizationType' => 'clinic', 'version' => 2])->assertConflict();
        $this->as($this->outsider)->getJson(self::ORGANIZATIONS.'?search=GREEN&organizationType=hospital')->assertOk()->assertJsonPath('meta.total', 1);

        $this->as($this->admin)->postJson("/api/v1/platform/organizations/{$this->org}/suspend", ['reasonCode' => 'policy_violation'])->assertOk();
        $this->as($this->outsider)->getJson(self::ORGANIZATIONS."/{$id}")->assertNotFound();
    }

    public function test_owners_maintain_facilities(): void
    {
        $organization = $this->profile()->id;
        $body = ['healthcareOrganizationId' => $organization, 'name' => 'Main Branch', 'district' => 'Dhaka', 'address' => 'Road 1'];
        $this->as($this->member)->postJson(self::FACILITIES, $body)->assertForbidden();
        $this->as($this->owner)->postJson(self::FACILITIES, ['name' => 'X'])->assertUnprocessable()
            ->assertJsonValidationErrors(['healthcareOrganizationId', 'district']);
        $id = $this->postJson(self::FACILITIES, $body)->assertCreated()
            ->assertJson(['slug' => 'main-branch', 'district' => 'Dhaka', 'city' => null, 'status' => 'active', 'version' => 1])->json('id');
        $this->postJson(self::FACILITIES, $body)->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->postJson(self::FACILITIES, [...$body, 'name' => 'Main  branch!'])->assertCreated();

        $this->patchJson(self::FACILITIES."/{$id}", ['address' => null, 'version' => 1])->assertOk()->assertJson(['address' => null, 'version' => 2]);
        $this->patchJson(self::FACILITIES."/{$id}", ['address' => 'Old', 'version' => 1])->assertConflict();
        $this->patchJson(self::FACILITIES."/{$id}", ['healthcareOrganizationId' => $organization, 'version' => 2])->assertUnprocessable();
    }

    public function test_the_public_sees_only_active_facilities_of_published_organizations(): void
    {
        $id = $this->as($this->owner)->postJson(self::FACILITIES, ['healthcareOrganizationId' => $this->profile()->id, 'name' => 'Main', 'district' => 'Dhaka'])
            ->assertCreated()->json('id');
        $this->as($this->outsider)->getJson(self::FACILITIES)->assertOk()->assertJsonPath('meta.total', 0);
        $this->patchJson(self::FACILITIES."/{$id}", ['name' => 'Mine', 'version' => 1])->assertNotFound();

        $this->publish();
        $this->as($this->outsider)->getJson(self::FACILITIES.'?district=Dhaka&healthcareOrganizationId='.$this->profile()->id)
            ->assertOk()->assertJsonPath('data.0.id', $id);
        $this->patchJson(self::FACILITIES."/{$id}", ['name' => 'Mine', 'version' => 1])->assertForbidden();

        HealthcareFacility::query()->whereKey($id)->update(['status' => 'inactive']);
        $this->getJson(self::FACILITIES."/{$id}")->assertNotFound();
        $this->as($this->member)->getJson(self::FACILITIES."/{$id}")->assertOk()->assertJsonPath('status', 'inactive');
    }

    private function profile(): HealthcareOrganization
    {
        return HealthcareOrganization::query()->where('organization_id', $this->org)->sole();
    }

    private function publish(): void
    {
        $this->as($this->owner);
        if (! VerificationRequest::query()->where('status', 'submitted')->exists()) {
            $this->postJson('/api/v1/verification-requests', ['subjectType' => 'organization', 'subjectId' => $this->org])->assertCreated();
        }
        $review = VerificationRequest::query()->where('status', 'submitted')->sole()->id;
        $this->as($this->admin)->postJson("/api/v1/verification-requests/{$review}/approve", ['reasonCode' => 'verified_synthetic'])->assertOk();
        $this->as($this->owner);
    }
}
