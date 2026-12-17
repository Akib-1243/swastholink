<?php

declare(strict_types=1);

namespace Tests\Feature\PersonalHealth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class FamilyMemberTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_a_patient_lists_their_family_members(): void
    {
        $this->addMember('Nana Roy', 'parent');

        $this->as($this->patientUser)->getJson('/api/v1/family-members')
            ->assertOk()
            ->assertJsonPath('data.0.displayName', 'Nana Roy')
            ->assertJsonPath('data.0.relationshipLabel', 'Parent')
            ->assertJsonPath('data.0.isEmergencyContact', true);
    }

    public function test_a_family_member_is_added_and_then_withdrawn(): void
    {
        $id = $this->addMember('Nana Roy', 'parent')->json('id');

        $this->as($this->patientUser)->getJson("/api/v1/family-members/{$id}")->assertOk()
            ->assertJsonPath('displayName', 'Nana Roy');

        $this->as($this->patientUser)->postJson("/api/v1/family-members/{$id}/revoke")->assertOk()
            ->assertJsonPath('revokedAt', fn ($value) => is_string($value));

        $this->as($this->patientUser)->getJson("/api/v1/family-members/{$id}")->assertNotFound();
        $this->as($this->patientUser)->getJson('/api/v1/family-members')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_an_unknown_relationship_is_refused(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/family-members',
            ['displayName' => 'Nana Roy', 'relationshipType' => 'neighbour'])->assertUnprocessable()
            ->assertJsonValidationErrors('relationshipType');
    }

    public function test_a_name_is_required(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/family-members',
            ['relationshipType' => 'parent'])->assertUnprocessable()->assertJsonValidationErrors('displayName');
    }

    public function test_another_patient_cannot_read_or_change_the_list(): void
    {
        $id = $this->addMember('Nana Roy', 'parent')->json('id');
        $stranger = \App\Modules\Platform\Identity\Models\User::factory()->create(['name' => 'Una Stranger']);
        $this->as($stranger)->getJson('/api/v1/family-members')->assertForbidden();
        $this->as($stranger)->getJson("/api/v1/family-members/{$id}")->assertForbidden();
        $this->as($stranger)->postJson("/api/v1/family-members/{$id}/revoke")->assertForbidden();
    }

    public function test_a_signed_out_user_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson('/api/v1/family-members')->assertUnauthorized();
    }

    public function test_the_change_is_audited(): void
    {
        $this->addMember('Nana Roy', 'parent');

        $this->assertDatabaseHas('audit_events', ['action' => 'family_member.create']);
    }

    public function test_a_patient_names_a_delegate_and_withdraws_the_right(): void
    {
        $member = $this->addMember('Nana Roy', 'guardian')->json('id');

        $delegate = $this->as($this->patientUser)->postJson('/api/v1/patient-relationships', [
            'familyMemberId' => $member,
            'relationshipType' => 'guardian',
            'validFrom' => '2026-01-01T00:00:00Z',
        ])->assertCreated()->json('id');

        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships')
            ->assertOk()->assertJsonCount(1, 'data');

        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$delegate}/revoke")->assertOk();
        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_a_delegate_must_name_a_member_of_the_same_patient(): void
    {
        $other = \App\Modules\Platform\Identity\Models\User::factory()->create(['name' => 'Otto Other']);
        $otherPatient = $this->as($other)->postJson('/api/v1/patients',
            ['displayName' => 'Otto Other', 'birthDate' => '1988-01-01', 'administrativeGender' => 'male'])->assertCreated()->json('id');
        $foreign = \App\Modules\PersonalHealth\FamilyHealth\Models\FamilyMember::query()->create([
            'patient_id' => $otherPatient, 'display_name' => 'Other Nana', 'relationship_type' => 'parent',
        ]);

        $this->as($this->patientUser)->postJson('/api/v1/patient-relationships', [
            'familyMemberId' => $foreign->id,
            'relationshipType' => 'guardian',
            'validFrom' => '2026-01-01T00:00:00Z',
        ])->assertNotFound();
    }

    public function test_only_emergency_contacts_are_listed_when_asked(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/family-members', [
            'displayName' => 'Nana Roy', 'relationshipType' => 'parent', 'isEmergencyContact' => true,
        ])->assertCreated();
        $this->as($this->patientUser)->postJson('/api/v1/family-members', [
            'displayName' => 'Aunt Mai', 'relationshipType' => 'sibling',
        ])->assertCreated();

        $this->as($this->patientUser)->getJson('/api/v1/family-members')
            ->assertOk()->assertJsonCount(2, 'data');
        $this->as($this->patientUser)->getJson('/api/v1/family-members?emergency=1')
            ->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.displayName', 'Nana Roy');
    }

    private function addMember(string $name, string $relationship): \Illuminate\Testing\TestResponse
    {
        return $this->as($this->patientUser)->postJson('/api/v1/family-members', [
            'displayName' => $name,
            'relationshipType' => $relationship,
            'phone' => '+8801700000000',
            'isEmergencyContact' => true,
        ])->assertCreated();
    }
}
