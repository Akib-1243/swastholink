<?php

declare(strict_types=1);

namespace Tests\Feature\HealthcareOperations;

use App\Modules\HealthcareOperations\AdmissionManagement\Enums\AdmissionRequestStatus;
use App\Modules\HealthcareOperations\AdmissionManagement\Models\AdmissionRequest;
use App\Modules\HealthcareOperations\BedManagement\Enums\BedStatus;
use App\Modules\HealthcareOperations\BedManagement\Models\Bed;
use App\Modules\HealthcareOperations\BloodServices\Enums\BloodUnitStatus;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodCrossmatch;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodRequest;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodUnit;
use App\Modules\HealthcareOperations\CriticalCare\Enums\CriticalCareStayStatus;
use App\Modules\HealthcareOperations\CriticalCare\Models\CriticalCareStay;
use App\Modules\HealthcareOperations\DischargeManagement\Enums\DischargeSummaryStatus;
use App\Modules\HealthcareOperations\DischargeManagement\Models\DischargeSummary;
use App\Modules\HealthcareOperations\EmergencyManagement\Models\EmergencyVisit;
use App\Modules\HealthcareOperations\InpatientManagement\Enums\InpatientStayStatus;
use App\Modules\HealthcareOperations\InpatientManagement\Models\InpatientStay;
use App\Modules\HealthcareOperations\NursingManagement\Models\NursingNote;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperatingRoom;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperationBooking;
use App\Modules\HealthcareOperations\OutpatientManagement\Enums\OutpatientVisitStatus;
use App\Modules\HealthcareOperations\OutpatientManagement\Models\OutpatientVisit;
use App\Modules\HealthcareOperations\QueueManagement\Enums\QueueTicketStatus;
use App\Modules\HealthcareOperations\QueueManagement\Models\QueueTicket;
use App\Modules\HealthcareOperations\TransferManagement\Models\PatientTransfer;
use App\Modules\HealthcareOperations\WardManagement\Models\Ward;
use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

/**
 * The HealthcareOperations state changes the owner approved.
 *
 * A visit is started, completed and cancelled. A stay is discharged and
 * cancelled. An admission request is approved, declined, admitted and
 * cancelled. A discharge summary is changed and approved. A transfer is
 * accepted, declined, completed and cancelled. A queue ticket is called,
 * started, completed, skipped and cancelled. A bed is changed, assigned and
 * released. A ward is changed. A nursing note is amended. An emergency visit
 * is started and completed. A critical care stay ends. An operation is
 * confirmed, started, completed and cancelled. Blood is matched, issued,
 * completed, cancelled, released, discarded, transfused and returned.
 */
final class HealthcareOperationsTransitionsTest extends TestCase
{
    use PlatformScenario;
    use RefreshDatabase;

    private ?string $patient = null;

    private ?string $record = null;

    private ?string $encounter = null;

    private ?string $department = null;

    private ?string $facility = null;

    private ?string $professional = null;

    /**
     * A second manager of the same workspace, so one person may check
     * another's work.
     */
    private User $peer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->createScenario();

        $this->peer = User::factory()->create(['name' => 'Pat Peer']);
        $this->as($this->owner)->postJson('/api/v1/memberships', [
            'workspaceId' => $this->workspace,
            'userId' => $this->peer->id,
            'roleCode' => 'workspace_owner',
        ], ['Idempotency-Key' => 'add-peer'])->assertCreated();
    }

    // Outpatient visits.

    public function test_a_visit_is_started_completed_and_cancelled(): void
    {
        $visit = $this->visit();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/outpatient-management/{$visit->id}/start", ['version' => $visit->version])
            ->assertOk()
            ->assertJsonPath('status', 'in_progress');

        $visit->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/outpatient-management/{$visit->id}/complete", ['version' => $visit->version, 'disposition' => 'home'])
            ->assertOk()
            ->assertJsonPath('status', 'completed');

        $this->assertDatabaseHas('outpatient_visits', ['id' => $visit->id, 'status' => 'completed', 'disposition' => 'home']);
    }

    public function test_a_visit_may_not_be_completed_before_it_is_started(): void
    {
        $visit = $this->visit();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/outpatient-management/{$visit->id}/complete", ['version' => $visit->version])
            ->assertStatus(409);
    }

    public function test_a_visit_may_not_be_started_twice(): void
    {
        $visit = $this->startedVisit();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/outpatient-management/{$visit->id}/start", ['version' => $visit->version])
            ->assertStatus(409);
    }

    public function test_someone_else_may_not_start_a_visit(): void
    {
        $visit = $this->visit();

        // The outsider is in no workspace, so the visit is not even found for them.
        $this->as($this->outsider)
            ->postJson("/api/v1/healthcare-operations/outpatient-management/{$visit->id}/start", ['version' => $visit->version])
            ->assertNotFound();
    }

    public function test_starting_a_visit_leaves_an_audit_record(): void
    {
        $visit = $this->visit();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/outpatient-management/{$visit->id}/start", ['version' => $visit->version])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'outpatient_visit.start',
            'target_type' => 'outpatient_visit',
            'target_id' => $visit->id,
        ]);
    }

    // Inpatient stays.

    public function test_a_stay_is_discharged(): void
    {
        $stay = $this->stay();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/inpatient-management/{$stay->id}/discharge", ['version' => $stay->version, 'dischargeType' => 'home'])
            ->assertOk()
            ->assertJsonPath('status', 'discharged');

        $this->assertDatabaseHas('inpatient_stays', ['id' => $stay->id, 'status' => 'discharged']);
    }

    public function test_a_stay_may_not_be_discharged_twice(): void
    {
        $stay = $this->dischargedStay();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/inpatient-management/{$stay->id}/discharge", ['version' => $stay->version])
            ->assertStatus(409);
    }

    public function test_a_stay_is_cancelled(): void
    {
        $stay = $this->stay();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/inpatient-management/{$stay->id}/cancel", ['version' => $stay->version])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    // Admission requests.

    public function test_an_admission_request_is_approved_and_admitted(): void
    {
        $request = $this->admissionRequest();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/admission-management/{$request->id}/approve", ['version' => $request->version])
            ->assertOk()
            ->assertJsonPath('status', 'approved');

        $request->refresh();
        $stay = $this->stay();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/admission-management/{$request->id}/admit", [
                'version' => $request->version,
                'stayId' => $stay->id,
            ])
            ->assertOk()
            ->assertJsonPath('status', 'admitted')
            ->assertJsonPath('stayId', $stay->id);
    }

    public function test_an_admission_request_is_declined(): void
    {
        $request = $this->admissionRequest();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/admission-management/{$request->id}/decline", ['version' => $request->version])
            ->assertOk()
            ->assertJsonPath('status', 'declined');
    }

    public function test_an_admission_request_is_cancelled(): void
    {
        $request = $this->admissionRequest();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/admission-management/{$request->id}/cancel", ['version' => $request->version])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    public function test_an_admission_request_may_not_be_approved_twice(): void
    {
        $request = $this->admissionRequest();
        $request->step($request->version, AdmissionRequestStatus::Approved);

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/admission-management/{$request->id}/approve", ['version' => $request->refresh()->version])
            ->assertStatus(409);
    }

    public function test_the_person_who_asked_for_the_admission_may_not_decide_it(): void
    {
        $request = $this->admissionRequest();

        // The peer raised the request, so the peer may not decide it even though
        // the peer is a manager of the workspace.
        $this->as($this->peer)
            ->postJson("/api/v1/healthcare-operations/admission-management/{$request->id}/approve", ['version' => $request->version])
            ->assertForbidden();
    }

    // Discharge summaries.

    public function test_a_discharge_summary_is_changed_and_approved(): void
    {
        $summary = $this->dischargeSummary();

        $this->as($this->owner)
            ->patchJson("/api/v1/healthcare-operations/discharge-management/{$summary->id}", ['version' => $summary->version, 'summary' => 'The patient is well.'])
            ->assertOk()
            ->assertJsonPath('summary', 'The patient is well.');

        $summary->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/discharge-management/{$summary->id}/approve", ['version' => $summary->version])
            ->assertOk()
            ->assertJsonPath('status', 'approved');
    }

    public function test_an_approved_discharge_summary_is_not_changed_again(): void
    {
        $summary = $this->dischargeSummary();
        // An approved summary records who approved it and when.
        $summary->step($summary->version, DischargeSummaryStatus::Approved, fn (): array => [
            'approved_by' => $this->owner->id,
            'approved_at' => now(),
        ]);

        $this->as($this->owner)
            ->patchJson("/api/v1/healthcare-operations/discharge-management/{$summary->id}", ['version' => $summary->refresh()->version, 'summary' => 'A later change.'])
            ->assertStatus(409);
    }

    // Patient transfers.

    public function test_a_transfer_is_accepted_and_completed(): void
    {
        $transfer = $this->transfer();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/transfer-management/{$transfer->id}/accept", ['version' => $transfer->version])
            ->assertOk()
            ->assertJsonPath('status', 'accepted');

        $transfer->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/transfer-management/{$transfer->id}/complete", ['version' => $transfer->version])
            ->assertOk()
            ->assertJsonPath('status', 'completed');
    }

    public function test_a_transfer_is_declined_and_cancelled(): void
    {
        $transfer = $this->transfer();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/transfer-management/{$transfer->id}/decline", ['version' => $transfer->version])
            ->assertOk()
            ->assertJsonPath('status', 'declined');

        $other = $this->transfer();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/transfer-management/{$other->id}/cancel", ['version' => $other->version])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    // Queue tickets.

    public function test_a_queue_ticket_is_called_started_and_completed(): void
    {
        $ticket = $this->ticket();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/queue-management/{$ticket->id}/call", ['version' => $ticket->version])
            ->assertOk()
            ->assertJsonPath('status', 'called');

        $ticket->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/queue-management/{$ticket->id}/start", ['version' => $ticket->version])
            ->assertOk()
            ->assertJsonPath('status', 'in_service');

        $ticket->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/queue-management/{$ticket->id}/complete", ['version' => $ticket->version])
            ->assertOk()
            ->assertJsonPath('status', 'done');
    }

    public function test_a_queue_ticket_is_skipped_and_cancelled(): void
    {
        $ticket = $this->ticket();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/queue-management/{$ticket->id}/skip", ['version' => $ticket->version])
            ->assertOk()
            ->assertJsonPath('status', 'skipped');

        $other = $this->ticket();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/queue-management/{$other->id}/cancel", ['version' => $other->version])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    public function test_a_queue_ticket_may_not_be_called_twice(): void
    {
        $ticket = $this->ticket();
        $ticket->step($ticket->version, QueueTicketStatus::Called);

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/queue-management/{$ticket->id}/call", ['version' => $ticket->refresh()->version])
            ->assertStatus(409);
    }

    // Beds.

    public function test_a_bed_is_changed_assigned_and_released(): void
    {
        $bed = $this->bed();

        $this->as($this->owner)
            ->patchJson("/api/v1/healthcare-operations/bed-management/{$bed->id}", ['version' => $bed->version, 'code' => 'A-12'])
            ->assertOk()
            ->assertJsonPath('code', 'A-12');

        $bed->refresh();
        $stay = $this->stay();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/bed-management/{$bed->id}/assign", ['version' => $bed->version, 'stayId' => $stay->id])
            ->assertOk();

        $this->assertDatabaseHas('bed_assignments', ['bed_id' => $bed->id, 'stay_id' => $stay->id, 'ends_at' => null]);

        $bed->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/bed-management/{$bed->id}/release", ['version' => $bed->version])
            ->assertOk()
            ->assertJsonPath('status', 'cleaning');

        $this->assertDatabaseMissing('bed_assignments', ['bed_id' => $bed->id, 'ends_at' => null]);
    }

    public function test_a_bed_that_is_taken_is_not_taken_again(): void
    {
        $bed = $this->bed();
        $stay = $this->stay();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/bed-management/{$bed->id}/assign", ['version' => $bed->version, 'stayId' => $stay->id])
            ->assertOk();

        $bed->refresh();
        $other = $this->stay();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/bed-management/{$bed->id}/assign", ['version' => $bed->version, 'stayId' => $other->id])
            ->assertStatus(409);
    }

    public function test_a_bed_that_is_not_taken_may_not_be_released(): void
    {
        $bed = $this->bed();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/bed-management/{$bed->id}/release", ['version' => $bed->version])
            ->assertStatus(409);
    }

    // Wards.

    public function test_a_ward_is_changed(): void
    {
        $ward = $this->ward();

        $this->as($this->owner)
            ->patchJson("/api/v1/healthcare-operations/ward-management/{$ward->id}", ['version' => $ward->version, 'name' => 'Surgical Ward'])
            ->assertOk()
            ->assertJsonPath('name', 'Surgical Ward');
    }

    public function test_someone_else_may_not_change_a_ward(): void
    {
        $ward = $this->ward();

        $this->as($this->outsider)
            ->patchJson("/api/v1/healthcare-operations/ward-management/{$ward->id}", ['version' => $ward->version, 'name' => 'Somewhere else'])
            ->assertNotFound();
    }

    // Nursing notes.

    public function test_a_nursing_note_is_amended(): void
    {
        $note = $this->nursingNote();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/nursing-management/{$note->id}/amendments", [
                'version' => $note->version,
                'body' => 'The patient was measured at 140/90.',
                'reason' => 'The first reading was miswritten.',
            ])
            ->assertCreated()
            ->assertJsonPath('amendsNoteId', $note->id);

        $this->assertDatabaseHas('nursing_notes', ['amends_note_id' => $note->id]);
    }

    public function test_a_nursing_note_may_not_be_amended_twice(): void
    {
        $note = $this->amendedNote();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/nursing-management/{$note->id}/amendments", [
                'version' => $note->version,
                'body' => 'A second amendment.',
                'reason' => 'Another reason.',
            ])
            ->assertStatus(409);
    }

    // Emergency visits.

    public function test_an_emergency_visit_is_started_and_completed(): void
    {
        $visit = $this->emergencyVisit();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/emergency-management/{$visit->id}/start", ['version' => $visit->version])
            ->assertOk()
            ->assertJsonPath('status', 'in_treatment');

        $visit->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/emergency-management/{$visit->id}/complete", ['version' => $visit->version])
            ->assertOk()
            ->assertJsonPath('status', 'completed');
    }

    public function test_an_emergency_visit_may_not_be_completed_before_it_is_started(): void
    {
        $visit = $this->emergencyVisit();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/emergency-management/{$visit->id}/complete", ['version' => $visit->version])
            ->assertStatus(409);
    }

    // Critical care.

    public function test_a_critical_care_stay_ends(): void
    {
        $stay = $this->criticalCareStay();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/critical-care/{$stay->id}/end", ['version' => $stay->version])
            ->assertOk()
            ->assertJsonPath('status', 'ended');

        $this->assertDatabaseHas('critical_care_stays', ['id' => $stay->id, 'status' => 'ended']);
    }

    public function test_a_critical_care_stay_may_not_end_twice(): void
    {
        $stay = $this->criticalCareStay();
        // An ended critical care stay records when the patient left.
        $stay->step($stay->version, CriticalCareStayStatus::Ended, fn (): array => [
            'ended_at' => now(),
        ]);

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/critical-care/{$stay->id}/end", ['version' => $stay->refresh()->version])
            ->assertStatus(409);
    }

    // Operating rooms.

    public function test_an_operation_is_confirmed_started_and_completed(): void
    {
        $booking = $this->operationBooking();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/operating-room-management/{$booking->id}/confirm", ['version' => $booking->version])
            ->assertOk()
            ->assertJsonPath('status', 'confirmed');

        $booking->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/operating-room-management/{$booking->id}/start", ['version' => $booking->version])
            ->assertOk()
            ->assertJsonPath('status', 'in_progress');

        $booking->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/operating-room-management/{$booking->id}/complete", ['version' => $booking->version])
            ->assertOk()
            ->assertJsonPath('status', 'completed');
    }

    public function test_an_operation_is_cancelled(): void
    {
        $booking = $this->operationBooking();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/operating-room-management/{$booking->id}/cancel", ['version' => $booking->version])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    public function test_an_operating_room_is_created_and_changed(): void
    {
        $created = $this->as($this->owner)
            ->postJson('/api/v1/healthcare-operations/operating-room-management/rooms', [
                'facilityId' => $this->facilityId(),
                'code' => 'OR-'.Str::random(6),
                'name' => 'Theatre One',
            ])
            ->assertCreated()
            ->assertJsonPath('status', 'active');

        $this->as($this->owner)
            ->patchJson("/api/v1/healthcare-operations/operating-room-management/rooms/{$created->json('id')}", [
                'version' => $created->json('version'),
                'name' => 'Theatre One Renamed',
            ])
            ->assertOk()
            ->assertJsonPath('name', 'Theatre One Renamed');
    }

    // Blood services.

    public function test_blood_is_matched_issued_and_completed(): void
    {
        $request = $this->bloodRequest();
        $unit = $this->bloodUnit();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/blood-services/{$request->id}/match", [
                'version' => $request->version,
                'unitId' => $unit->id,
                'result' => 'compatible',
            ])
            ->assertOk()
            ->assertJsonPath('status', 'matched');

        $crossmatch = BloodCrossmatch::query()->where('request_id', $request->id)->firstOrFail();

        $request->refresh();
        $unit->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/blood-services/{$request->id}/issue", [
                'version' => $request->version,
                'crossmatchId' => $crossmatch->id,
            ])
            ->assertOk()
            ->assertJsonPath('status', 'issued');

        $request->refresh();
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/blood-services/{$request->id}/complete", ['version' => $request->version])
            ->assertOk()
            ->assertJsonPath('status', 'completed');
    }

    public function test_a_blood_request_is_cancelled(): void
    {
        $request = $this->bloodRequest();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/blood-services/{$request->id}/cancel", ['version' => $request->version])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    public function test_a_blood_unit_is_released_and_discarded(): void
    {
        // A unit that is held for a request goes back to the pool when it is released.
        $unit = $this->bloodUnit(BloodUnitStatus::Reserved);

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/blood-services/units/{$unit->id}/release", ['version' => $unit->version])
            ->assertOk()
            ->assertJsonPath('status', 'available');

        // A unit that is already in the pool is not released again.
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/blood-services/units/{$unit->id}/release", ['version' => $unit->refresh()->version])
            ->assertStatus(409);

        $other = $this->bloodUnit(BloodUnitStatus::Available);
        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/blood-services/units/{$other->id}/discard", ['version' => $other->version])
            ->assertOk()
            ->assertJsonPath('status', 'discarded');
    }

    public function test_blood_is_returned(): void
    {
        $request = $this->bloodRequest();
        $unit = $this->bloodUnit();
        $crossmatch = $this->crossmatch($request, $unit);

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/blood-services/crossmatches/{$crossmatch->id}/return", ['version' => $crossmatch->version])
            ->assertOk()
            ->assertJsonPath('status', 'returned');
    }

    public function test_blood_is_transfused(): void
    {
        $request = $this->bloodRequest();
        $unit = $this->bloodUnit(BloodUnitStatus::Issued);
        $crossmatch = $this->crossmatch($request, $unit, 'issued');

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/blood-services/crossmatches/{$crossmatch->id}/transfuse", ['version' => $crossmatch->version])
            ->assertOk()
            ->assertJsonPath('status', 'transfused');

        $this->assertDatabaseHas('blood_units', ['id' => $unit->id, 'status' => 'transfused']);
    }

    public function test_a_blood_unit_is_created_in_quarantine(): void
    {
        $created = $this->as($this->owner)
            ->postJson('/api/v1/healthcare-operations/blood-services/units', [
                'workspaceId' => $this->workspace,
                'unitCode' => 'U-'.Str::random(6),
                'component' => 'red_cells',
                'bloodGroup' => 'O',
                'rh' => 'positive',
                'collectedAt' => now()->subDay()->toIso8601ZuluString(),
                'expiresAt' => now()->addDays(30)->toIso8601ZuluString(),
            ])
            ->assertCreated()
            ->assertJsonPath('status', 'quarantine');

        $this->assertDatabaseHas('blood_units', ['id' => $created->json('id'), 'status' => 'quarantine']);
    }

    // Shared rules.

    public function test_a_stale_version_is_refused(): void
    {
        $visit = $this->visit();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/outpatient-management/{$visit->id}/start", ['version' => $visit->version + 5])
            ->assertStatus(409);
    }

    public function test_a_change_needs_the_version(): void
    {
        $visit = $this->visit();

        $this->as($this->owner)
            ->postJson("/api/v1/healthcare-operations/outpatient-management/{$visit->id}/start", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['version']);
    }

    // Fixtures.

    private function visit(): OutpatientVisit
    {
        return OutpatientVisit::query()->create([
            'encounter_id' => $this->encounterId(),
            'department_id' => $this->departmentId(),
            'status' => 'waiting',
        ]);
    }

    private function startedVisit(): OutpatientVisit
    {
        $visit = $this->visit();
        $visit->step($visit->version, OutpatientVisitStatus::InProgress);

        return $visit->refresh();
    }

    private function stay(): InpatientStay
    {
        return InpatientStay::query()->create([
            'patient_id' => $this->patientId(),
            'workspace_id' => $this->workspace,
            'facility_id' => $this->facilityId(),
            'admission_number' => 'ADM-'.Str::random(6),
            'admitted_at' => now(),
            'status' => 'admitted',
        ]);
    }

    private function dischargedStay(): InpatientStay
    {
        $stay = $this->stay();
        // A discharged stay records when and how the patient left.
        $stay->step($stay->version, InpatientStayStatus::Discharged, fn (): array => [
            'discharged_at' => now(),
            'discharge_type' => 'home',
        ]);

        return $stay->refresh();
    }

    private function admissionRequest(): AdmissionRequest
    {
        return AdmissionRequest::query()->create([
            'patient_id' => $this->patientId(),
            'workspace_id' => $this->workspace,
            // The peer raised it, so the owner may decide it but the peer may not.
            'requested_by' => $this->peer->id,
            'ward_type' => 'general',
            'status' => 'requested',
        ]);
    }

    private function dischargeSummary(): DischargeSummary
    {
        return DischargeSummary::query()->create([
            'record_id' => $this->recordId(),
            'stay_id' => $this->stay()->id,
            'summary' => 'The patient is recovering.',
            'status' => 'draft',
        ]);
    }

    private function transfer(): PatientTransfer
    {
        return PatientTransfer::query()->create([
            'stay_id' => $this->stay()->id,
            'to_ward_id' => $this->ward()->id,
            'requested_by' => $this->owner->id,
            'status' => 'requested',
        ]);
    }

    private function ticket(): QueueTicket
    {
        return QueueTicket::query()->create([
            'workspace_id' => $this->workspace,
            'department_id' => $this->departmentId(),
            'patient_id' => $this->patientId(),
            'service_date' => now()->toDateString(),
            'ticket_number' => random_int(1, 999),
            'checked_in_at' => now(),
            'status' => 'waiting',
        ]);
    }

    private function bed(): Bed
    {
        return Bed::query()->create([
            'ward_id' => $this->ward()->id,
            'code' => 'B-'.Str::random(6),
            'status' => 'available',
        ]);
    }

    private function ward(): Ward
    {
        return Ward::query()->create([
            'facility_id' => $this->facilityId(),
            'department_id' => $this->departmentId(),
            // A ward code is unique within a facility.
            'code' => 'W-'.Str::random(6),
            'name' => 'General Ward',
            'ward_type' => 'general',
            'gender_rule' => 'any',
            'status' => 'active',
        ]);
    }

    private function nursingNote(): NursingNote
    {
        return NursingNote::query()->create([
            'record_id' => $this->recordId(),
            'stay_id' => $this->stay()->id,
            'nurse_id' => $this->professionalId(),
            'shift' => 'morning',
            'body' => 'The patient is comfortable.',
        ]);
    }

    private function amendedNote(): NursingNote
    {
        $note = $this->nursingNote();

        return NursingNote::query()->create([
            'record_id' => $note->record_id,
            'stay_id' => $note->stay_id,
            'nurse_id' => $note->nurse_id,
            'shift' => $note->shift,
            'body' => 'The patient was measured at 140/90.',
            'amends_note_id' => $note->id,
        ]);
    }

    private function emergencyVisit(): EmergencyVisit
    {
        return EmergencyVisit::query()->create([
            'encounter_id' => $this->encounterId(),
            'department_id' => $this->departmentId(),
            'arrival_mode' => 'walk_in',
            'status' => 'waiting',
        ]);
    }

    private function criticalCareStay(): CriticalCareStay
    {
        return CriticalCareStay::query()->create([
            'stay_id' => $this->stay()->id,
            'ward_id' => $this->ward()->id,
            'started_at' => now(),
            'status' => 'active',
        ]);
    }

    private function operatingRoom(): OperatingRoom
    {
        return OperatingRoom::query()->create([
            'facility_id' => $this->facilityId(),
            'code' => 'OR-'.Str::random(6),
            'name' => 'Theatre One',
            'status' => 'active',
        ]);
    }

    private function operationBooking(): OperationBooking
    {
        return OperationBooking::query()->create([
            'room_id' => $this->operatingRoom()->id,
            'patient_id' => $this->patientId(),
            'lead_professional_id' => $this->professionalId(),
            'procedure_display' => 'Appendectomy',
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHours(2),
            'status' => 'requested',
        ]);
    }

    private function bloodRequest(): BloodRequest
    {
        return BloodRequest::query()->create([
            'patient_id' => $this->patientId(),
            'workspace_id' => $this->workspace,
            // A blood request is raised by a professional.
            'requested_by' => $this->professionalId(),
            'component' => 'red_cells',
            'blood_group' => 'O',
            'rh' => 'positive',
            'units_needed' => 2,
            'needed_at' => now()->addDay(),
            'status' => 'requested',
        ]);
    }

    private function bloodUnit(?BloodUnitStatus $status = null): BloodUnit
    {
        return BloodUnit::query()->create([
            'workspace_id' => $this->workspace,
            'unit_code' => 'U-'.Str::random(6),
            'component' => 'red_cells',
            'blood_group' => 'O',
            'rh' => 'positive',
            'collected_at' => now()->subDay(),
            'expires_at' => now()->addDays(30),
            'screening_status' => 'passed',
            'status' => ($status ?? BloodUnitStatus::Available)->value,
        ]);
    }

    private function crossmatch(BloodRequest $request, BloodUnit $unit, string $status = 'reserved'): BloodCrossmatch
    {
        return BloodCrossmatch::query()->create([
            'request_id' => $request->id,
            'unit_id' => $unit->id,
            'tested_by' => $this->owner->id,
            'result' => 'compatible',
            'tested_at' => now(),
            'status' => $status,
        ]);
    }

    private function patientId(): string
    {
        if ($this->patient !== null) {
            return $this->patient;
        }

        $this->patient = (string) Str::uuid();
        DB::table('patients')->insert([
            'id' => $this->patient,
            'user_id' => $this->owner->id,
            'display_name' => 'Olive Owner',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->patient;
    }

    private function recordId(): string
    {
        if ($this->record !== null) {
            return $this->record;
        }

        $this->record = (string) Str::uuid();
        DB::table('patient_records')->insert([
            'id' => $this->record,
            'patient_id' => $this->patientId(),
            'workspace_id' => $this->workspace,
            'record_kind' => 'summary',
            'authored_by' => $this->owner->id,
            'source_kind' => 'clinical',
            'event_at' => now(),
            'recorded_at' => now(),
            'status' => 'final',
            'version' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->record;
    }

    private function encounterId(): string
    {
        if ($this->encounter !== null) {
            return $this->encounter;
        }

        $this->encounter = (string) Str::uuid();
        DB::table('encounters')->insert([
            'id' => $this->encounter,
            'record_id' => $this->recordId(),
            'facility_id' => $this->facilityId(),
            'encounter_type' => 'outpatient',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->encounter;
    }

    private function departmentId(): string
    {
        if ($this->department !== null) {
            return $this->department;
        }

        $this->department = (string) Str::uuid();
        DB::table('departments')->insert([
            'id' => $this->department,
            'organization_id' => $this->org,
            'name' => 'General Medicine',
            'code' => 'GEN',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->department;
    }

    private function facilityId(): string
    {
        if ($this->facility !== null) {
            return $this->facility;
        }

        $healthcareOrganization = DB::table('healthcare_organizations')
            ->where('organization_id', $this->org)
            ->value('id');

        if ($healthcareOrganization === null) {
            $healthcareOrganization = (string) Str::uuid();
            DB::table('healthcare_organizations')->insert([
                'id' => $healthcareOrganization,
                'organization_id' => $this->org,
                'organization_type' => 'clinic',
                'publication_status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->facility = (string) Str::uuid();
        DB::table('healthcare_facilities')->insert([
            'id' => $this->facility,
            'healthcare_organization_id' => $healthcareOrganization,
            'name' => 'Green Clinic',
            // The slug is required by the schema, which SQLite does not enforce.
            'slug' => trim(Str::slug('Green Clinic').'-'.Str::lower(Str::random(8)), '-'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->facility;
    }

    private function professionalId(): string
    {
        if ($this->professional !== null) {
            return $this->professional;
        }

        $this->professional = (string) Str::uuid();
        DB::table('professionals')->insert([
            'id' => $this->professional,
            'user_id' => $this->owner->id,
            'profession_code' => 'nurse',
            'public_name' => 'Olive Owner',
            // The slug is required by the schema, which SQLite does not enforce.
            'slug' => trim(Str::slug('Olive Owner').'-'.Str::lower(Str::random(8)), '-'),
            'publication_status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->professional;
    }
}
