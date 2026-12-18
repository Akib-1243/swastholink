<?php

declare(strict_types=1);

namespace Tests\Feature\Privacy;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\DataRetention\Models\LegalHold;
use App\Modules\Privacy\DataRetention\Models\RetentionRule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/**
 * The account privacy view: access granted, choices made, requests raised and
 * how long data is kept.
 */
final class AccountPrivacyTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    /* ------------------------------------------------------------------ */
    /* Access grants */
    /* ------------------------------------------------------------------ */

    public function test_a_patient_reads_the_access_they_granted(): void
    {
        $this->grant([['recordKind' => 'observation', 'action' => 'read']])->assertCreated();

        $this->as($this->patientUser)->getJson('/api/v1/privacy/access-grants')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.patientId', $this->patient)
            ->assertJsonPath('data.0.status', 'active')
            ->assertJsonPath('data.0.scopes.0.recordKind', 'observation')
            ->assertJsonPath('data.0.recipient.kind', 'workspace')
            ->assertJsonPath('data.0.recipient.id', $this->workspace);
    }

    public function test_the_access_grant_page_excludes_revoked_grants(): void
    {
        $grant = $this->grant([['recordKind' => 'observation', 'action' => 'read']])->assertCreated()->json('id');

        $this->getJson('/api/v1/privacy/access-grants')->assertOk()->assertJsonPath('meta.total', 1);
        $this->postJson("/api/v1/consents/{$grant}/revoke")->assertOk();
        $this->getJson('/api/v1/privacy/access-grants')->assertOk()->assertJsonPath('meta.total', 0);
    }

    public function test_a_patient_reads_one_grant(): void
    {
        $grant = $this->grant([['recordKind' => 'observation', 'action' => 'read']])->assertCreated();

        $this->as($this->patientUser)->getJson('/api/v1/privacy/access-grants/'.$grant->json('id'))
            ->assertOk()
            ->assertJsonPath('id', $grant->json('id'));
    }

    public function test_a_patient_cannot_read_the_grant_of_another_patient(): void
    {
        $grant = $this->grant([['recordKind' => 'observation', 'action' => 'read']])->assertCreated();

        $other = User::factory()->create();
        $this->as($other)->postJson('/api/v1/patients', [
            'displayName' => 'Other Patient', 'birthDate' => '1988-01-01', 'administrativeGender' => 'male',
        ])->assertCreated();

        // The rival has a profile of their own, so the grant is simply not there for them.
        $this->as($other)->getJson('/api/v1/privacy/access-grants')
            ->assertOk()->assertJsonPath('meta.total', 0);

        $this->as($other)->getJson('/api/v1/privacy/access-grants/'.$grant->json('id'))
            ->assertNotFound();
    }

    public function test_an_unrelated_account_has_no_access_grants(): void
    {
        $grant = $this->grant([['recordKind' => 'observation', 'action' => 'read']])->assertCreated()->json('id');
        $stranger = User::factory()->create();

        $this->as($stranger)->getJson('/api/v1/privacy/access-grants')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson("/api/v1/privacy/access-grants/{$grant}")->assertNotFound();
    }

    public function test_a_signed_out_visitor_is_refused_the_grants(): void
    {
        $this->flushSession();
        $this->app['auth']->forgetGuards();

        $this->getJson('/api/v1/privacy/access-grants')->assertUnauthorized();
    }

    /* ------------------------------------------------------------------ */
    /* Privacy preferences */
    /* ------------------------------------------------------------------ */

    public function test_a_person_reads_their_own_preferences(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/privacy/privacy-preferences', [
            'preferenceKey' => 'analytics', 'enabled' => false,
        ])->assertCreated()->assertJson(['preferenceKey' => 'analytics', 'enabled' => false]);

        $this->as($this->patientUser)->getJson('/api/v1/privacy/privacy-preferences')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.preferenceKey', 'analytics')
            ->assertJsonPath('data.0.enabled', false);
    }

    public function test_a_person_changes_their_own_preference(): void
    {
        $created = $this->as($this->patientUser)->postJson('/api/v1/privacy/privacy-preferences', [
            'preferenceKey' => 'ai_assistance', 'enabled' => false,
        ])->assertCreated();

        $this->as($this->patientUser)->patchJson('/api/v1/privacy/privacy-preferences/'.$created->json('id'), [
            'enabled' => true, 'version' => $created->json('version'),
        ])->assertOk()->assertJson(['enabled' => true, 'version' => $created->json('version') + 1]);
    }

    public function test_one_account_cannot_read_or_change_the_preference_of_another(): void
    {
        $created = $this->as($this->patientUser)->postJson('/api/v1/privacy/privacy-preferences', [
            'preferenceKey' => 'analytics', 'enabled' => false,
        ])->assertCreated();

        $other = User::factory()->create();

        $this->as($other)->getJson('/api/v1/privacy/privacy-preferences')
            ->assertOk()->assertJsonPath('meta.total', 0);

        $this->as($other)->getJson('/api/v1/privacy/privacy-preferences/'.$created->json('id'))
            ->assertNotFound();

        $this->as($other)->patchJson('/api/v1/privacy/privacy-preferences/'.$created->json('id'), ['enabled' => true, 'version' => $created->json('version')])
            ->assertNotFound();
    }

    public function test_a_preference_for_another_account_is_refused(): void
    {
        $other = User::factory()->create();

        $this->as($this->patientUser)->postJson('/api/v1/privacy/privacy-preferences', [
            'userId' => $other->id, 'preferenceKey' => 'analytics', 'enabled' => true,
        ])->assertUnprocessable()->assertJsonValidationErrors('userId');
        $this->assertDatabaseMissing('privacy_preferences', ['user_id' => $other->id]);
    }

    public function test_an_unknown_preference_key_is_refused(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/privacy/privacy-preferences', [
            'preferenceKey' => 'not_a_real_preference', 'enabled' => true,
        ])->assertUnprocessable()->assertJsonValidationErrors('preferenceKey');
    }

    public function test_a_stale_preference_change_is_refused(): void
    {
        $created = $this->as($this->patientUser)->postJson('/api/v1/privacy/privacy-preferences', [
            'preferenceKey' => 'analytics', 'enabled' => true,
        ])->assertCreated();

        $this->as($this->patientUser)->patchJson('/api/v1/privacy/privacy-preferences/'.$created->json('id'), [
            'enabled' => false, 'version' => 99,
        ])->assertStatus(409);
    }

    public function test_a_preference_change_is_audited(): void
    {
        $created = $this->as($this->patientUser)->postJson('/api/v1/privacy/privacy-preferences', [
            'preferenceKey' => 'analytics', 'enabled' => true,
        ])->assertCreated();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'privacy_preference.create',
            'target_id' => $created->json('id'),
            'outcome' => 'success',
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* Data-subject requests */
    /* ------------------------------------------------------------------ */

    public function test_a_person_raises_a_request_and_reads_it_back(): void
    {
        $request = $this->as($this->patientUser)->postJson('/api/v1/privacy/data-subject-requests', [
            'patientId' => $this->patient, 'requestType' => 'access', 'details' => 'Please send me a copy.',
        ])->assertCreated()->assertJson(['requestType' => 'access', 'status' => 'received', 'patientId' => $this->patient]);

        $this->as($this->patientUser)->getJson('/api/v1/privacy/data-subject-requests')
            ->assertOk()->assertJsonPath('meta.total', 1);

        $this->as($this->patientUser)->getJson('/api/v1/privacy/data-subject-requests/'.$request->json('id'))
            ->assertOk()->assertJsonPath('details', 'Please send me a copy.');
    }

    public function test_one_account_cannot_read_the_request_of_another(): void
    {
        $request = $this->as($this->patientUser)->postJson('/api/v1/privacy/data-subject-requests', [
            'patientId' => $this->patient, 'requestType' => 'access',
        ])->assertCreated();

        $other = User::factory()->create();

        $this->as($other)->getJson('/api/v1/privacy/data-subject-requests')
            ->assertOk()->assertJsonPath('meta.total', 0);

        $this->as($other)->getJson('/api/v1/privacy/data-subject-requests/'.$request->json('id'))
            ->assertNotFound();
    }

    public function test_a_request_for_another_patient_is_refused(): void
    {
        $other = User::factory()->create();
        $otherPatient = $this->as($other)->postJson('/api/v1/patients', [
            'displayName' => 'Other Patient', 'birthDate' => '1988-01-01', 'administrativeGender' => 'male',
        ])->assertCreated()->json('id');

        $this->as($this->patientUser)->postJson('/api/v1/privacy/data-subject-requests', [
            'patientId' => $otherPatient, 'requestType' => 'access',
        ])->assertUnprocessable()->assertJsonValidationErrors('patientId');
    }

    public function test_a_request_for_another_account_is_refused(): void
    {
        $other = User::factory()->create();

        $this->as($this->patientUser)->postJson('/api/v1/privacy/data-subject-requests', [
            'userId' => $other->id, 'requestType' => 'access',
        ])->assertUnprocessable()->assertJsonValidationErrors('userId');
        $this->assertDatabaseMissing('data_subject_requests', ['user_id' => $other->id]);
    }

    public function test_an_unknown_request_type_is_refused(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/privacy/data-subject-requests', [
            'requestType' => 'teleport_my_data',
        ])->assertStatus(422);
    }

    public function test_a_request_is_audited(): void
    {
        $request = $this->as($this->patientUser)->postJson('/api/v1/privacy/data-subject-requests', [
            'patientId' => $this->patient, 'requestType' => 'erasure',
        ])->assertCreated();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'data_subject_request.create',
            'target_id' => $request->json('id'),
            'outcome' => 'success',
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* Data retention */
    /* ------------------------------------------------------------------ */

    public function test_a_retention_manager_reads_the_rules(): void
    {
        $rule = $this->retentionRule();

        $this->as($this->admin)->getJson('/api/v1/privacy/data-retention')
            ->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.recordKind', 'observation')
            ->assertJsonPath('data.0.retentionDays', 3650)
            ->assertJsonPath('data.0.status', 'draft');

        $this->getJson('/api/v1/privacy/data-retention/'.$rule->id)
            ->assertOk()->assertJsonPath('recordKind', 'observation');
    }

    public function test_a_patient_cannot_read_staff_retention_rules_or_hold_details(): void
    {
        $rule = $this->retentionRule();
        LegalHold::query()->create(['scope_id' => $rule->id, 'reason' => 'Synthetic hold', 'placed_at' => now()]);

        $this->as($this->patientUser)->getJson('/api/v1/privacy/data-retention')->assertForbidden();
        $this->getJson('/api/v1/privacy/data-retention/'.$rule->id)->assertForbidden();
    }

    public function test_an_unknown_retention_rule_is_not_found(): void
    {
        $this->as($this->admin)->getJson('/api/v1/privacy/data-retention/00000000-0000-4000-8000-000000000000')
            ->assertNotFound();
    }

    public function test_privacy_writes_enforce_the_supported_methods_and_actor(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/privacy/access-grants', [])->assertForbidden();
        $this->patchJson('/api/v1/privacy/access-grants/00000000-0000-4000-8000-000000000000', [])->assertMethodNotAllowed();

        $rule = $this->retentionRule();
        $this->postJson('/api/v1/privacy/data-retention/'.$rule->id.'/review', ['decision' => 'activate', 'version' => 1])
            ->assertForbidden();

        $request = $this->postJson('/api/v1/privacy/data-subject-requests', [
            'requestType' => 'access',
        ])->assertCreated();
        $this->patchJson('/api/v1/privacy/data-subject-requests/'.$request->json('id'), [])->assertMethodNotAllowed();
    }

    private function retentionRule(): RetentionRule
    {
        return RetentionRule::query()->create([
            'record_kind' => 'observation',
            'jurisdiction' => 'BD',
            'policy_version' => 'test-v1',
            'retention_days' => 3650,
            'action' => 'delete',
            'legal_basis' => 'Synthetic example.',
        ]);
    }

    public function test_the_consent_module_still_serves_its_own_routes(): void
    {
        // The privacy module must not have taken over the consent routes.
        $this->as($this->patientUser)->getJson('/api/v1/consents')->assertOk();
        $this->assertSame(0, Consent::query()->whereNull('id')->count());
    }
}
