<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Modules\Clinical\ClinicalDecisionSupport\Models\ClinicalDecisionReview;
use App\Modules\Clinical\Observations\Models\Observation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

final class ClinicalDecisionSupportTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
    }

    public function test_a_verified_clinician_with_consent_accepts_a_decision_review(): void
    {
        $review = $this->seedReview();

        $this->as($this->doctor)
            ->postJson("/api/v1/clinical/clinical-decision-support/{$review->id}/accept", [
                'version' => 1,
                'decisionReason' => 'Matches patient presentation.',
            ])
            ->assertOk()
            ->assertJsonPath('id', $review->id)
            ->assertJsonPath('status', 'accepted')
            ->assertJsonPath('version', 2)
            ->assertJsonPath('reviewerId', $this->doctor->id)
            ->assertJsonPath('decisionReason', 'Matches patient presentation.')
            ->assertJsonPath('reviewedAt', fn ($value): bool => is_string($value) && $value !== '');

        $this->assertDatabaseHas('audit_events', [
            'action' => 'clinical.decision_review.accept',
            'target_type' => 'clinical_decision_review',
            'target_id' => $review->id,
            'workspace_id' => $this->workspace,
        ]);
    }

    public function test_a_verified_clinician_with_consent_rejects_a_decision_review(): void
    {
        $review = $this->seedReview();

        $this->as($this->doctor)
            ->postJson("/api/v1/clinical/clinical-decision-support/{$review->id}/reject", [
                'version' => 1,
                'decisionReason' => 'Contraindicated by allergy history.',
            ])
            ->assertOk()
            ->assertJsonPath('status', 'rejected')
            ->assertJsonPath('version', 2)
            ->assertJsonPath('reviewerId', $this->doctor->id)
            ->assertJsonPath('decisionReason', 'Contraindicated by allergy history.');

        $this->assertDatabaseHas('audit_events', [
            'action' => 'clinical.decision_review.reject',
            'target_type' => 'clinical_decision_review',
            'target_id' => $review->id,
            'workspace_id' => $this->workspace,
        ]);
    }

    public function test_rejecting_requires_a_decision_reason(): void
    {
        $review = $this->seedReview();

        $this->as($this->doctor)
            ->postJson("/api/v1/clinical/clinical-decision-support/{$review->id}/reject", [
                'version' => 1,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('decisionReason');
    }

    public function test_stale_version_and_repeat_transitions_are_refused(): void
    {
        $review = $this->seedReview();

        $this->as($this->doctor)
            ->postJson("/api/v1/clinical/clinical-decision-support/{$review->id}/accept", [
                'version' => 99,
            ])
            ->assertConflict();

        $this->as($this->doctor)
            ->postJson("/api/v1/clinical/clinical-decision-support/{$review->id}/accept", [
                'version' => 1,
            ])
            ->assertOk();

        $this->as($this->doctor)
            ->postJson("/api/v1/clinical/clinical-decision-support/{$review->id}/reject", [
                'version' => 2,
                'decisionReason' => 'Too late.',
            ])
            ->assertConflict();
    }

    public function test_missing_write_consent_is_refused(): void
    {
        $review = $this->seedReview();

        $this->as($this->patientUser)
            ->postJson("/api/v1/consents/{$this->consent}/revoke")
            ->assertOk();

        $this->as($this->doctor)
            ->postJson("/api/v1/clinical/clinical-decision-support/{$review->id}/accept", [
                'version' => 1,
            ])
            ->assertForbidden();
    }

    public function test_outsiders_patients_and_admins_cannot_see_or_decide_a_review(): void
    {
        $review = $this->seedReview();

        foreach ([$this->rival, $this->patientUser, $this->admin] as $actor) {
            $this->as($actor)
                ->postJson("/api/v1/clinical/clinical-decision-support/{$review->id}/accept", [
                    'version' => 1,
                ])
                ->assertNotFound();
        }
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $review = $this->seedReview();

        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->postJson("/api/v1/clinical/clinical-decision-support/{$review->id}/accept", [
            'version' => 1,
        ])->assertUnauthorized();
    }

    private function seedReview(): ClinicalDecisionReview
    {
        $observationId = $this->enter('observations', [
            'display' => 'Blood pressure',
            'valueKind' => 'numeric',
            'value' => '150',
            'unit' => 'mmHg',
            'unitCode' => 'mm[Hg]',
        ])->assertCreated()->json('id');

        $recordId = Observation::query()->findOrFail($observationId)->record_id;

        return ClinicalDecisionReview::query()->create([
            'record_id' => $recordId,
            'rule_key' => 'bp.high',
            'recommendation' => 'Review elevated blood pressure.',
        ]);
    }
}
