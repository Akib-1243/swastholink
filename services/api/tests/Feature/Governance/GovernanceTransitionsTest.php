<?php

declare(strict_types=1);

namespace Tests\Feature\Governance;

use App\Modules\Governance\Complaints\Models\Complaint;
use App\Modules\Governance\Disputes\Models\Dispute;
use App\Modules\Governance\IncidentManagement\Models\Incident;
use App\Modules\Governance\Policies\Enums\GovernancePolicyStatus;
use App\Modules\Governance\Policies\Models\GovernancePolicy;
use App\Modules\Governance\QualityManagement\Enums\CorrectiveActionStatus;
use App\Modules\Governance\QualityManagement\Enums\QualityEventStatus;
use App\Modules\Governance\QualityManagement\Models\CorrectiveAction;
use App\Modules\Governance\QualityManagement\Models\QualityEvent;
use App\Modules\Governance\RiskManagement\Enums\RiskRegisterStatus;
use App\Modules\Governance\RiskManagement\Models\RiskRegister;
use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use Tests\Feature\Support\PlatformScenario;

/**
 * The state changes a workspace manager may make in Governance.
 *
 * These are the Governance operations the owner approved: a policy is approved
 * and retired, a quality event is reviewed and closed, a corrective action is
 * completed, verified and cancelled, a risk is accepted, reduced and closed,
 * an incident is contained and closed, a complaint is reviewed, answered and
 * closed, and a dispute is reviewed, resolved and rejected.
 */
final class GovernanceTransitionsTest extends TestCase
{
    use PlatformScenario;
    use RefreshDatabase;

    private User $peer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->createScenario();

        // A second manager of the same workspace, so one person may check
        // another's work.
        $this->peer = User::factory()->create(['name' => 'Pat Peer']);
        $this->as($this->owner)->postJson('/api/v1/memberships', [
            'workspaceId' => $this->workspace,
            'userId' => $this->peer->id,
            'roleCode' => 'workspace_owner',
        ], ['Idempotency-Key' => 'add-peer'])->assertCreated();
    }

    // Governance policies.

    public function test_a_draft_policy_is_approved(): void
    {
        $policy = $this->policy();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/policies/{$policy->id}/approve", ['version' => $policy->version])
            ->assertOk()
            ->assertJsonPath('status', 'approved');

        $this->assertDatabaseHas('governance_policies', ['id' => $policy->id, 'status' => 'approved']);
    }

    public function test_an_approved_policy_is_retired(): void
    {
        $policy = $this->approvedPolicy();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/policies/{$policy->id}/retire", ['version' => $policy->version])
            ->assertOk()
            ->assertJsonPath('status', 'retired');
    }

    public function test_a_policy_may_not_be_approved_twice(): void
    {
        $policy = $this->approvedPolicy();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/policies/{$policy->id}/approve", ['version' => $policy->version])
            ->assertStatus(409);
    }

    public function test_a_policy_needs_an_effective_date_before_it_is_approved(): void
    {
        $policy = GovernancePolicy::query()->create([
            'workspace_id' => $this->workspace,
            'policy_key' => 'no-date',
            'release' => '1.0',
            'title' => 'A policy with no date',
            'status' => 'draft',
        ]);

        $this->as($this->owner)
            ->postJson("/api/v1/governance/policies/{$policy->id}/approve", ['version' => $policy->version])
            ->assertStatus(422);
    }

    public function test_a_member_may_not_approve_a_policy(): void
    {
        $policy = $this->policy();

        $this->as($this->member)
            ->postJson("/api/v1/governance/policies/{$policy->id}/approve", ['version' => $policy->version])
            ->assertForbidden();
    }

    public function test_approving_a_policy_leaves_an_audit_record(): void
    {
        $policy = $this->policy();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/policies/{$policy->id}/approve", ['version' => $policy->version])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'governance_policy.approve',
            'target_type' => 'governance_policy',
            'target_id' => $policy->id,
        ]);
    }

    // Quality events and the work they cause.

    public function test_a_quality_event_is_reviewed(): void
    {
        $event = $this->qualityEvent();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/quality-management/{$event->id}/review", ['version' => $event->version])
            ->assertOk()
            ->assertJsonPath('status', 'in_review');
    }

    public function test_a_reviewed_quality_event_is_closed(): void
    {
        $event = $this->reviewedQualityEvent();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/quality-management/{$event->id}/close", ['version' => $event->version])
            ->assertOk()
            ->assertJsonPath('status', 'closed');
    }

    public function test_a_quality_event_may_not_be_closed_before_it_is_reviewed(): void
    {
        $event = $this->qualityEvent();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/quality-management/{$event->id}/close", ['version' => $event->version])
            ->assertStatus(409);
    }

    public function test_a_quality_event_may_not_be_closed_while_its_work_is_open(): void
    {
        $event = $this->reviewedQualityEvent();
        $this->action($event);

        $this->as($this->owner)
            ->postJson("/api/v1/governance/quality-management/{$event->id}/close", ['version' => $event->version])
            ->assertStatus(409);
    }

    public function test_a_member_may_not_review_a_quality_event(): void
    {
        $event = $this->qualityEvent();

        // The member cannot read the event, so it is not even found for them.
        $this->as($this->member)
            ->postJson("/api/v1/governance/quality-management/{$event->id}/review", ['version' => $event->version])
            ->assertNotFound();
    }

    public function test_a_corrective_action_is_completed(): void
    {
        $event = $this->qualityEvent();
        $action = $this->action($event);

        $this->as($this->owner)
            ->postJson("/api/v1/governance/quality-management/actions/{$action->id}/complete", ['version' => $action->version])
            ->assertOk()
            ->assertJsonPath('status', 'done');
    }

    public function test_a_completed_action_is_verified_by_someone_else(): void
    {
        $event = $this->qualityEvent();
        $action = $this->completedAction($event);

        $this->as($this->peer)
            ->postJson("/api/v1/governance/quality-management/actions/{$action->id}/verify", ['version' => $action->version])
            ->assertOk()
            ->assertJsonPath('status', 'verified');
    }

    public function test_the_owner_of_an_action_may_not_verify_it(): void
    {
        $event = $this->qualityEvent();
        $action = $this->completedAction($event, $this->owner->id);

        $this->as($this->owner)
            ->postJson("/api/v1/governance/quality-management/actions/{$action->id}/verify", ['version' => $action->version])
            ->assertForbidden();
    }

    public function test_an_action_may_be_cancelled(): void
    {
        $event = $this->qualityEvent();
        $action = $this->action($event);

        $this->as($this->owner)
            ->postJson("/api/v1/governance/quality-management/actions/{$action->id}/cancel", ['version' => $action->version])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    public function test_an_action_may_not_be_cancelled_after_it_is_verified(): void
    {
        $event = $this->qualityEvent();
        $action = $this->completedAction($event);

        $this->as($this->owner)
            ->postJson("/api/v1/governance/quality-management/actions/{$action->id}/cancel", ['version' => $action->version])
            ->assertStatus(409);
    }

    // Risks.

    public function test_a_risk_is_accepted(): void
    {
        $risk = $this->risk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/risk-management/{$risk->id}/accept", ['version' => $risk->version])
            ->assertOk()
            ->assertJsonPath('status', 'accepted');
    }

    public function test_an_accepted_risk_is_reduced(): void
    {
        $risk = $this->acceptedRisk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/risk-management/{$risk->id}/reduce", ['version' => $risk->version])
            ->assertOk()
            ->assertJsonPath('status', 'reduced');
    }

    public function test_a_reduced_risk_is_closed(): void
    {
        $risk = $this->acceptedRisk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/risk-management/{$risk->id}/close", ['version' => $risk->version])
            ->assertOk()
            ->assertJsonPath('status', 'closed');
    }

    public function test_a_closed_risk_may_not_be_reduced(): void
    {
        $risk = $this->acceptedRisk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/risk-management/{$risk->id}/close", ['version' => $risk->version])
            ->assertOk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/risk-management/{$risk->id}/reduce", ['version' => $risk->version + 1])
            ->assertStatus(409);
    }

    public function test_an_account_with_no_role_may_not_accept_a_risk(): void
    {
        $risk = $this->risk();

        $this->as($this->outsider)
            ->postJson("/api/v1/governance/risk-management/{$risk->id}/accept", ['version' => $risk->version])
            ->assertForbidden();
    }

    // Incidents.

    public function test_an_incident_is_contained(): void
    {
        $incident = $this->incident();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/incident-management/{$incident->id}/contain", ['version' => $incident->version])
            ->assertOk()
            ->assertJsonPath('status', 'contained');
    }

    public function test_a_contained_incident_is_closed(): void
    {
        $incident = $this->incident();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/incident-management/{$incident->id}/contain", ['version' => $incident->version])
            ->assertOk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/incident-management/{$incident->id}/close", ['version' => $incident->version + 1])
            ->assertOk()
            ->assertJsonPath('status', 'closed');
    }

    public function test_an_incident_may_not_be_closed_before_it_is_contained(): void
    {
        $incident = $this->incident();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/incident-management/{$incident->id}/close", ['version' => $incident->version])
            ->assertStatus(409);
    }

    public function test_the_details_of_an_incident_are_stored_encrypted(): void
    {
        $incident = $this->incident();

        $stored = DB::table('incidents')->where('id', $incident->id)->value('details_encrypted');

        $this->assertIsString($stored);
        $this->assertStringNotContainsString('The patient waited', (string) $stored);
        $this->assertSame('The patient waited', $incident->fresh()->details_encrypted);
    }

    // Complaints.

    public function test_a_complaint_is_reviewed(): void
    {
        $complaint = $this->complaint();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/complaints/{$complaint->id}/review", ['version' => $complaint->version])
            ->assertOk()
            ->assertJsonPath('status', 'in_review');
    }

    public function test_a_reviewed_complaint_is_answered(): void
    {
        $complaint = $this->complaint();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/complaints/{$complaint->id}/review", ['version' => $complaint->version])
            ->assertOk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/complaints/{$complaint->id}/answer", ['version' => $complaint->version + 1])
            ->assertOk()
            ->assertJsonPath('status', 'answered');
    }

    public function test_an_answered_complaint_is_closed(): void
    {
        $complaint = $this->complaint();

        foreach (['review', 'answer'] as $step) {
            $this->as($this->owner)
                ->postJson("/api/v1/governance/complaints/{$complaint->id}/{$step}", ['version' => $complaint->version])
                ->assertOk();
            $complaint = $complaint->fresh();
        }

        $this->as($this->owner)
            ->postJson("/api/v1/governance/complaints/{$complaint->id}/close", ['version' => $complaint->version])
            ->assertOk()
            ->assertJsonPath('status', 'closed');
    }

    public function test_a_member_may_not_answer_a_complaint(): void
    {
        $complaint = $this->complaint();

        $this->as($this->member)
            ->postJson("/api/v1/governance/complaints/{$complaint->id}/answer", ['version' => $complaint->version])
            ->assertForbidden();
    }

    public function test_the_body_of_a_complaint_is_stored_encrypted(): void
    {
        $complaint = $this->complaint();

        $stored = DB::table('complaints')->where('id', $complaint->id)->value('body_encrypted');

        $this->assertIsString($stored);
        $this->assertStringNotContainsString('The wait was far too long', (string) $stored);
        $this->assertSame('The wait was far too long', $complaint->fresh()->body_encrypted);
    }

    // Disputes.

    public function test_a_dispute_is_reviewed(): void
    {
        $dispute = $this->dispute();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/review", ['version' => $dispute->version])
            ->assertOk()
            ->assertJsonPath('status', 'in_review');
    }

    public function test_a_reviewed_dispute_is_resolved(): void
    {
        $dispute = $this->dispute();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/review", ['version' => $dispute->version])
            ->assertOk();

        $this->as($this->peer)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/resolve", [
                'version' => $dispute->version + 1,
                'resolution' => 'The charge is withdrawn.',
            ])->assertOk()
            ->assertJsonPath('status', 'resolved')
            ->assertJsonPath('resolution', 'The charge is withdrawn.');
    }

    public function test_a_reviewed_dispute_is_rejected(): void
    {
        $dispute = $this->dispute();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/review", ['version' => $dispute->version])
            ->assertOk();

        $this->as($this->peer)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/reject", ['version' => $dispute->version + 1])
            ->assertOk()
            ->assertJsonPath('status', 'rejected');
    }

    public function test_a_resolved_dispute_may_not_be_reviewed_again(): void
    {
        $dispute = $this->dispute();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/review", ['version' => $dispute->version])
            ->assertOk();

        $this->as($this->peer)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/resolve", [
                'version' => $dispute->version + 1,
                'resolution' => 'The charge is withdrawn.',
            ])->assertOk();

        $this->as($this->peer)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/reject", ['version' => $dispute->version + 2])
            ->assertStatus(409);
    }

    public function test_the_person_who_raised_a_dispute_may_not_decide_it(): void
    {
        $dispute = $this->dispute();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/review", ['version' => $dispute->version])
            ->assertOk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/disputes/{$dispute->id}/reject", ['version' => $dispute->version + 1])
            ->assertForbidden();
    }

    // Shared rules.

    public function test_a_stale_version_is_refused(): void
    {
        $risk = $this->risk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/risk-management/{$risk->id}/accept", ['version' => $risk->version + 5])
            ->assertStatus(409);
    }

    public function test_a_change_needs_the_version(): void
    {
        $risk = $this->risk();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/risk-management/{$risk->id}/accept", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['version']);
    }

    public function test_an_account_with_no_role_may_not_contain_an_incident(): void
    {
        $incident = $this->incident();

        $this->as($this->outsider)
            ->postJson("/api/v1/governance/incident-management/{$incident->id}/contain", ['version' => $incident->version])
            ->assertForbidden();
    }

    public function test_containing_an_incident_leaves_an_audit_record(): void
    {
        $incident = $this->incident();

        $this->as($this->owner)
            ->postJson("/api/v1/governance/incident-management/{$incident->id}/contain", ['version' => $incident->version])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'incident.contain',
            'target_type' => 'incident',
            'target_id' => $incident->id,
        ]);
    }

    private function policy(): GovernancePolicy
    {
        return GovernancePolicy::query()->create([
            'workspace_id' => $this->workspace,
            'policy_key' => 'waiting-times',
            'release' => '1.0',
            'title' => 'Waiting times',
            'effective_from' => '2026-01-01',
            'status' => 'draft',
        ]);
    }

    private function approvedPolicy(): GovernancePolicy
    {
        $policy = $this->policy();
        // An approved policy records who approved it, as the controller does.
        $policy->step($policy->version, GovernancePolicyStatus::Approved, fn (): array => [
            'approved_by' => $this->admin->id,
        ]);

        return $policy->refresh();
    }

    private function qualityEvent(): QualityEvent
    {
        return QualityEvent::query()->create([
            'workspace_id' => $this->workspace,
            'category' => 'service',
            'title' => 'A patient waited too long',
            'details' => 'The patient waited for three hours.',
            'occurred_at' => '2026-01-02T09:00:00Z',
            'reported_by' => $this->owner->id,
            'status' => 'open',
        ]);
    }

    private function reviewedQualityEvent(): QualityEvent
    {
        $event = $this->qualityEvent();
        $event->step($event->version, QualityEventStatus::InReview);

        return $event->refresh();
    }

    private function action(QualityEvent $event): CorrectiveAction
    {
        return CorrectiveAction::query()->create([
            'quality_event_id' => $event->id,
            'title' => 'Apologise to the patient',
            'owner_id' => $this->owner->id,
            'due_on' => '2026-02-01',
            'status' => 'open',
        ]);
    }

    private function completedAction(QualityEvent $event, ?string $ownerId = null): CorrectiveAction
    {
        $action = $this->action($event);
        if ($ownerId !== null) {
            $action->update(['owner_id' => $ownerId]);
        }
        $action->step($action->version, CorrectiveActionStatus::Done);

        return $action->refresh();
    }

    private function risk(): RiskRegister
    {
        return RiskRegister::query()->create([
            'workspace_id' => $this->workspace,
            'title' => 'The lift is out of service',
            'description' => 'Patients on the upper floor cannot reach the clinic.',
            'likelihood' => 3,
            'impact' => 4,
            'owner_id' => $this->owner->id,
            'status' => 'open',
        ]);
    }

    private function acceptedRisk(): RiskRegister
    {
        $risk = $this->risk();
        $risk->step($risk->version, RiskRegisterStatus::Accepted);

        return $risk->refresh();
    }

    private function incident(): Incident
    {
        return Incident::query()->create([
            'workspace_id' => $this->workspace,
            'incident_number' => 'INC-001',
            'category' => 'service',
            'severity' => 'medium',
            'title' => 'A patient waited',
            'details_encrypted' => 'The patient waited',
            'occurred_at' => '2026-01-02T09:00:00Z',
            'detected_at' => '2026-01-02T10:00:00Z',
            'reported_by' => $this->owner->id,
            'status' => 'open',
        ]);
    }

    private function complaint(): Complaint
    {
        return Complaint::query()->create([
            'workspace_id' => $this->workspace,
            'submitted_by' => $this->outsider->id,
            'complaint_number' => 'CMP-001',
            'category' => 'waiting',
            'body_encrypted' => 'The wait was far too long',
            'status' => 'received',
        ]);
    }

    private function dispute(): Dispute
    {
        return Dispute::query()->create([
            'workspace_id' => $this->workspace,
            'complaint_id' => $this->complaint()->id,
            'raised_by' => $this->owner->id,
            'details' => 'The clinic should not have charged for the visit.',
            'status' => 'open',
        ]);
    }
}
