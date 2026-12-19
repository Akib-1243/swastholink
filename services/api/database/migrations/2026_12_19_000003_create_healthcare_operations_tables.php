<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The HealthcareOperations tables the owner-approved state changes need.
 *
 * The designed data dictionary (SL-DB-091 to SL-DB-105, SL-DB-265 to
 * SL-DB-267) describes the visits, stays, admissions, transfers, queue
 * tickets, beds, wards, notes, rooms, bookings and blood records that the
 * HealthcareOperations modules own.
 *
 * The designed statuses are kept in check constraints, so a state the
 * application does not know about can never be written.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wards', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('department_id')->nullable()->constrained('departments')->restrictOnDelete();
            $table->string('code', 32);
            $table->string('name', 120);
            $table->string('ward_type', 16);
            $table->string('gender_rule', 16)->default('any');
            $table->string('status', 16)->default('active');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['facility_id', 'code']);
            $table->index(['department_id']);
        });

        Schema::create('beds', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('ward_id')->constrained('wards')->restrictOnDelete();
            $table->string('code', 32);
            $table->string('status', 16)->default('available');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['ward_id', 'code']);
        });

        Schema::create('inpatient_stays', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('admission_number', 32);
            $table->foreignUuid('encounter_id')->nullable()->constrained('encounters')->restrictOnDelete();
            $table->foreignUuid('attending_professional_id')->nullable()->constrained('professionals')->restrictOnDelete();
            $table->timestampTz('admitted_at');
            $table->date('expected_discharge_on')->nullable();
            $table->timestampTz('discharged_at')->nullable();
            $table->string('discharge_type', 16)->nullable();
            $table->string('status', 16)->default('admitted');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['workspace_id', 'admission_number']);
            $table->index(['attending_professional_id']);
            $table->index(['encounter_id']);
            $table->index(['facility_id']);
            $table->index(['patient_id']);
        });

        Schema::create('bed_assignments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('bed_id')->constrained('beds')->restrictOnDelete();
            $table->foreignUuid('stay_id')->constrained('inpatient_stays')->restrictOnDelete();
            $table->foreignUuid('assigned_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['assigned_by']);
            $table->index(['bed_id']);
            $table->index(['stay_id']);
        });

        Schema::create('admission_requests', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('ward_type', 16);
            $table->string('priority', 16)->default('planned');
            $table->text('reason')->nullable();
            $table->date('wanted_on')->nullable();
            $table->foreignUuid('stay_id')->nullable()->constrained('inpatient_stays')->restrictOnDelete();
            $table->foreignUuid('decided_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('status', 16)->default('requested');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['decided_by']);
            $table->index(['patient_id']);
            $table->index(['requested_by']);
            $table->index(['workspace_id']);
        });

        Schema::create('discharge_summaries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->constrained('patient_records')->restrictOnDelete();
            $table->foreignUuid('stay_id')->constrained('inpatient_stays')->restrictOnDelete();
            $table->text('summary');
            $table->text('follow_up_text')->nullable();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('approved_at')->nullable();
            $table->string('status', 16)->default('draft');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['record_id']);
            $table->unique(['stay_id']);
            $table->index(['approved_by']);
        });

        Schema::create('patient_transfers', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('stay_id')->constrained('inpatient_stays')->restrictOnDelete();
            $table->foreignUuid('from_ward_id')->nullable()->constrained('wards')->restrictOnDelete();
            $table->foreignUuid('to_ward_id')->constrained('wards')->restrictOnDelete();
            $table->foreignUuid('to_bed_id')->nullable()->constrained('beds')->restrictOnDelete();
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('accepted_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('transferred_at')->nullable();
            $table->text('reason')->nullable();
            $table->string('status', 16)->default('requested');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['accepted_by']);
            $table->index(['from_ward_id']);
            $table->index(['requested_by']);
            $table->index(['stay_id']);
            $table->index(['to_bed_id']);
            $table->index(['to_ward_id']);
        });

        Schema::create('check_in_points', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('department_id')->nullable()->constrained('departments')->restrictOnDelete();
            $table->string('name', 120);
            $table->char('token_digest', 64);
            $table->string('status', 16)->default('active');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['token_digest']);
            $table->index(['department_id']);
            $table->index(['facility_id']);
            $table->index(['workspace_id']);
        });

        Schema::create('queue_tickets', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('department_id')->constrained('departments')->restrictOnDelete();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('appointment_id')->nullable()->constrained('appointments')->restrictOnDelete();
            $table->foreignUuid('check_in_point_id')->nullable()->constrained('check_in_points')->restrictOnDelete();
            $table->date('service_date');
            $table->unsignedInteger('ticket_number');
            $table->string('priority', 16)->default('normal');
            $table->string('status', 16)->default('waiting');
            $table->timestampTz('checked_in_at');
            $table->timestampTz('called_at')->nullable();
            $table->timestampTz('finished_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['department_id', 'service_date', 'ticket_number']);
            $table->index(['appointment_id']);
            $table->index(['check_in_point_id']);
            $table->index(['patient_id']);
            $table->index(['workspace_id']);
        });

        Schema::create('outpatient_visits', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('encounter_id')->constrained('encounters')->restrictOnDelete();
            $table->foreignUuid('department_id')->constrained('departments')->restrictOnDelete();
            $table->foreignUuid('queue_ticket_id')->nullable()->constrained('queue_tickets')->restrictOnDelete();
            $table->string('disposition', 16)->default('unknown');
            $table->string('status', 16)->default('waiting');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['encounter_id']);
            $table->index(['department_id']);
            $table->index(['queue_ticket_id']);
        });

        Schema::create('nursing_notes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->constrained('patient_records')->restrictOnDelete();
            $table->foreignUuid('stay_id')->constrained('inpatient_stays')->restrictOnDelete();
            $table->foreignUuid('nurse_id')->constrained('professionals')->restrictOnDelete();
            $table->string('shift', 16);
            $table->text('body');
            $table->uuid('amends_note_id')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            // A record may hold the original note and the notes that amend it.
            $table->index(['amends_note_id']);
            $table->index(['nurse_id']);
            $table->index(['record_id']);
            $table->index(['stay_id']);
        });

        Schema::table('nursing_notes', function (Blueprint $table): void {
            $table->foreign('amends_note_id')->references('id')->on('nursing_notes')->restrictOnDelete();
        });

        Schema::create('emergency_visits', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('encounter_id')->constrained('encounters')->restrictOnDelete();
            $table->foreignUuid('department_id')->constrained('departments')->restrictOnDelete();
            $table->string('arrival_mode', 16);
            $table->string('triage_scale', 32)->nullable();
            $table->smallInteger('triage_level')->nullable();
            $table->foreignUuid('triaged_by')->nullable()->constrained('professionals')->restrictOnDelete();
            $table->timestampTz('triaged_at')->nullable();
            $table->string('disposition', 16)->default('unknown');
            $table->string('status', 16)->default('waiting');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['encounter_id']);
            $table->index(['department_id']);
            $table->index(['triaged_by']);
        });

        Schema::create('critical_care_stays', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('stay_id')->constrained('inpatient_stays')->restrictOnDelete();
            $table->foreignUuid('ward_id')->constrained('wards')->restrictOnDelete();
            $table->timestampTz('started_at');
            $table->timestampTz('ended_at')->nullable();
            $table->boolean('ventilated')->default(false);
            $table->string('status', 16)->default('active');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['stay_id']);
            $table->index(['ward_id']);
        });

        Schema::create('operating_rooms', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('code', 32);
            $table->string('name', 120);
            $table->string('status', 16)->default('active');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['facility_id', 'code']);
        });

        Schema::create('operation_bookings', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('room_id')->constrained('operating_rooms')->restrictOnDelete();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('stay_id')->nullable()->constrained('inpatient_stays')->restrictOnDelete();
            $table->foreignUuid('encounter_id')->nullable()->constrained('encounters')->restrictOnDelete();
            $table->foreignUuid('lead_professional_id')->constrained('professionals')->restrictOnDelete();
            $table->string('procedure_display', 255);
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->timestampTz('actual_started_at')->nullable();
            $table->timestampTz('actual_ended_at')->nullable();
            $table->foreignUuid('consent_document_id')->nullable()->constrained('documents')->restrictOnDelete();
            $table->string('status', 16)->default('requested');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['consent_document_id']);
            $table->index(['encounter_id']);
            $table->index(['lead_professional_id']);
            $table->index(['patient_id']);
            $table->index(['room_id']);
            $table->index(['stay_id']);
        });

        Schema::create('blood_units', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('unit_code', 64);
            $table->string('component', 16);
            $table->string('blood_group', 16);
            $table->string('rh', 16);
            $table->timestampTz('collected_at');
            $table->timestampTz('expires_at');
            $table->string('screening_status', 16)->default('pending');
            $table->string('status', 16)->default('quarantine');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['workspace_id', 'unit_code']);
            $table->index(['workspace_id', 'status', 'blood_group', 'rh', 'expires_at']);
        });

        Schema::create('blood_requests', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('encounter_id')->nullable()->constrained('encounters')->restrictOnDelete();
            $table->foreignUuid('stay_id')->nullable()->constrained('inpatient_stays')->restrictOnDelete();
            $table->foreignUuid('requested_by')->constrained('professionals')->restrictOnDelete();
            $table->string('component', 16);
            $table->string('blood_group', 16);
            $table->string('rh', 16);
            $table->smallInteger('units_needed');
            $table->timestampTz('needed_at');
            $table->string('urgency', 16)->default('routine');
            $table->string('status', 16)->default('requested');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['encounter_id']);
            $table->index(['patient_id']);
            $table->index(['requested_by']);
            $table->index(['stay_id']);
            $table->index(['workspace_id']);
        });

        Schema::create('blood_crossmatches', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_id')->constrained('blood_requests')->restrictOnDelete();
            $table->foreignUuid('unit_id')->constrained('blood_units')->restrictOnDelete();
            $table->foreignUuid('tested_by')->constrained('users')->restrictOnDelete();
            $table->string('result', 16)->default('not_done');
            $table->timestampTz('tested_at');
            $table->timestampTz('reserved_until')->nullable();
            $table->timestampTz('issued_at')->nullable();
            $table->foreignUuid('issued_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->text('emergency_release_reason')->nullable();
            $table->string('status', 16)->default('tested');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['request_id', 'unit_id']);
            $table->index(['issued_by']);
            $table->index(['tested_by']);
            $table->index(['unit_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE wards ADD CONSTRAINT wards_ward_type_check CHECK (ward_type IN ('general', 'cabin', 'icu', 'hdu', 'nicu', 'maternity', 'emergency', 'isolation'))");
            DB::statement("ALTER TABLE wards ADD CONSTRAINT wards_gender_rule_check CHECK (gender_rule IN ('any', 'female', 'male'))");
            DB::statement("ALTER TABLE wards ADD CONSTRAINT wards_status_check CHECK (status IN ('active', 'closed'))");
            DB::statement("ALTER TABLE beds ADD CONSTRAINT beds_status_check CHECK (status IN ('available', 'cleaning', 'maintenance', 'closed'))");
            DB::statement("ALTER TABLE inpatient_stays ADD CONSTRAINT inpatient_stays_discharge_type_check CHECK (discharge_type IS NULL OR discharge_type IN ('recovered', 'referred', 'against_advice', 'absconded', 'died', 'other'))");
            DB::statement("ALTER TABLE inpatient_stays ADD CONSTRAINT inpatient_stays_status_check CHECK (status IN ('admitted', 'discharged', 'cancelled'))");
            DB::statement('ALTER TABLE inpatient_stays ADD CONSTRAINT inpatient_stays_discharge_check CHECK (discharged_at IS NULL OR discharged_at >= admitted_at)');
            DB::statement("ALTER TABLE inpatient_stays ADD CONSTRAINT inpatient_stays_discharge_state_check CHECK ((status = 'discharged') = (discharged_at IS NOT NULL))");
            DB::statement("ALTER TABLE admission_requests ADD CONSTRAINT admission_requests_ward_type_check CHECK (ward_type IN ('general', 'cabin', 'icu', 'hdu', 'nicu', 'maternity', 'emergency', 'isolation'))");
            DB::statement("ALTER TABLE admission_requests ADD CONSTRAINT admission_requests_priority_check CHECK (priority IN ('planned', 'urgent', 'emergency'))");
            DB::statement("ALTER TABLE admission_requests ADD CONSTRAINT admission_requests_status_check CHECK (status IN ('requested', 'approved', 'declined', 'admitted', 'cancelled'))");
            DB::statement("ALTER TABLE admission_requests ADD CONSTRAINT admission_requests_admitted_check CHECK ((status = 'admitted') = (stay_id IS NOT NULL))");
            DB::statement("ALTER TABLE discharge_summaries ADD CONSTRAINT discharge_summaries_status_check CHECK (status IN ('draft', 'approved'))");
            DB::statement("ALTER TABLE discharge_summaries ADD CONSTRAINT discharge_summaries_approved_check CHECK ((status = 'approved') = (approved_at IS NOT NULL) AND (approved_at IS NULL) = (approved_by IS NULL))");
            DB::statement("ALTER TABLE patient_transfers ADD CONSTRAINT patient_transfers_status_check CHECK (status IN ('requested', 'accepted', 'completed', 'declined', 'cancelled'))");
            DB::statement("ALTER TABLE patient_transfers ADD CONSTRAINT patient_transfers_wards_check CHECK (from_ward_id IS NULL OR from_ward_id <> to_ward_id)");
            DB::statement("ALTER TABLE patient_transfers ADD CONSTRAINT patient_transfers_completed_check CHECK ((status = 'completed') = (transferred_at IS NOT NULL))");
            DB::statement("ALTER TABLE check_in_points ADD CONSTRAINT check_in_points_status_check CHECK (status IN ('active', 'disabled'))");
            DB::statement("ALTER TABLE queue_tickets ADD CONSTRAINT queue_tickets_priority_check CHECK (priority IN ('normal', 'elderly', 'emergency'))");
            DB::statement("ALTER TABLE queue_tickets ADD CONSTRAINT queue_tickets_status_check CHECK (status IN ('waiting', 'called', 'in_service', 'done', 'skipped', 'cancelled'))");
            DB::statement('ALTER TABLE queue_tickets ADD CONSTRAINT queue_tickets_number_check CHECK (ticket_number > 0)');
            DB::statement("ALTER TABLE outpatient_visits ADD CONSTRAINT outpatient_visits_disposition_check CHECK (disposition IN ('home', 'admitted', 'referred', 'left', 'unknown'))");
            DB::statement("ALTER TABLE outpatient_visits ADD CONSTRAINT outpatient_visits_status_check CHECK (status IN ('waiting', 'in_progress', 'completed', 'cancelled'))");
            DB::statement("ALTER TABLE nursing_notes ADD CONSTRAINT nursing_notes_shift_check CHECK (shift IN ('morning', 'evening', 'night'))");
            DB::statement("ALTER TABLE emergency_visits ADD CONSTRAINT emergency_visits_arrival_mode_check CHECK (arrival_mode IN ('walk_in', 'ambulance', 'referred', 'police'))");
            DB::statement("ALTER TABLE emergency_visits ADD CONSTRAINT emergency_visits_disposition_check CHECK (disposition IN ('home', 'admitted', 'transferred', 'left', 'died', 'unknown'))");
            DB::statement("ALTER TABLE emergency_visits ADD CONSTRAINT emergency_visits_status_check CHECK (status IN ('waiting', 'in_treatment', 'completed'))");
            DB::statement('ALTER TABLE emergency_visits ADD CONSTRAINT emergency_visits_triage_check CHECK ((triage_level IS NULL) = (triage_scale IS NULL) AND (triage_level IS NULL) = (triaged_by IS NULL))');
            DB::statement("ALTER TABLE critical_care_stays ADD CONSTRAINT critical_care_stays_status_check CHECK (status IN ('active', 'ended'))");
            DB::statement('ALTER TABLE critical_care_stays ADD CONSTRAINT critical_care_stays_ended_check CHECK (ended_at IS NULL OR ended_at >= started_at)');
            DB::statement("ALTER TABLE critical_care_stays ADD CONSTRAINT critical_care_stays_active_check CHECK ((status = 'active') = (ended_at IS NULL))");
            DB::statement("ALTER TABLE operating_rooms ADD CONSTRAINT operating_rooms_status_check CHECK (status IN ('active', 'maintenance', 'closed'))");
            DB::statement("ALTER TABLE operation_bookings ADD CONSTRAINT operation_bookings_status_check CHECK (status IN ('requested', 'confirmed', 'in_progress', 'completed', 'cancelled'))");
            DB::statement('ALTER TABLE operation_bookings ADD CONSTRAINT operation_bookings_times_check CHECK (ends_at > starts_at)');
            DB::statement("ALTER TABLE blood_units ADD CONSTRAINT blood_units_component_check CHECK (component IN ('whole_blood', 'red_cells', 'platelets', 'plasma', 'cryoprecipitate'))");
            DB::statement("ALTER TABLE blood_units ADD CONSTRAINT blood_units_blood_group_check CHECK (blood_group IN ('A', 'B', 'AB', 'O'))");
            DB::statement("ALTER TABLE blood_units ADD CONSTRAINT blood_units_rh_check CHECK (rh IN ('positive', 'negative'))");
            DB::statement("ALTER TABLE blood_units ADD CONSTRAINT blood_units_screening_status_check CHECK (screening_status IN ('pending', 'passed', 'failed'))");
            DB::statement("ALTER TABLE blood_units ADD CONSTRAINT blood_units_status_check CHECK (status IN ('quarantine', 'available', 'reserved', 'issued', 'transfused', 'discarded', 'expired'))");
            DB::statement('ALTER TABLE blood_units ADD CONSTRAINT blood_units_expiry_check CHECK (expires_at > collected_at)');
            DB::statement("ALTER TABLE blood_units ADD CONSTRAINT blood_units_screened_check CHECK (status NOT IN ('available', 'reserved', 'issued', 'transfused') OR screening_status = 'passed')");
            DB::statement("ALTER TABLE blood_requests ADD CONSTRAINT blood_requests_component_check CHECK (component IN ('whole_blood', 'red_cells', 'platelets', 'plasma', 'cryoprecipitate'))");
            DB::statement("ALTER TABLE blood_requests ADD CONSTRAINT blood_requests_blood_group_check CHECK (blood_group IN ('A', 'B', 'AB', 'O'))");
            DB::statement("ALTER TABLE blood_requests ADD CONSTRAINT blood_requests_rh_check CHECK (rh IN ('positive', 'negative'))");
            DB::statement('ALTER TABLE blood_requests ADD CONSTRAINT blood_requests_units_check CHECK (units_needed > 0)');
            DB::statement("ALTER TABLE blood_requests ADD CONSTRAINT blood_requests_urgency_check CHECK (urgency IN ('routine', 'urgent', 'emergency'))");
            DB::statement("ALTER TABLE blood_requests ADD CONSTRAINT blood_requests_status_check CHECK (status IN ('requested', 'matched', 'issued', 'completed', 'cancelled'))");
            DB::statement("ALTER TABLE blood_crossmatches ADD CONSTRAINT blood_crossmatches_result_check CHECK (result IN ('compatible', 'incompatible', 'not_done'))");
            DB::statement("ALTER TABLE blood_crossmatches ADD CONSTRAINT blood_crossmatches_status_check CHECK (status IN ('tested', 'reserved', 'issued', 'transfused', 'returned'))");
            DB::statement("ALTER TABLE blood_crossmatches ADD CONSTRAINT blood_crossmatches_compatible_check CHECK (status = 'tested' OR result = 'compatible' OR (result = 'not_done' AND emergency_release_reason IS NOT NULL))");
            DB::statement('ALTER TABLE blood_crossmatches ADD CONSTRAINT blood_crossmatches_issued_check CHECK ((issued_at IS NULL) = (issued_by IS NULL))');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_crossmatches');
        Schema::dropIfExists('blood_requests');
        Schema::dropIfExists('blood_units');
        Schema::dropIfExists('operation_bookings');
        Schema::dropIfExists('operating_rooms');
        Schema::dropIfExists('critical_care_stays');
        Schema::dropIfExists('emergency_visits');
        Schema::dropIfExists('nursing_notes');
        Schema::dropIfExists('outpatient_visits');
        Schema::dropIfExists('queue_tickets');
        Schema::dropIfExists('check_in_points');
        Schema::dropIfExists('patient_transfers');
        Schema::dropIfExists('discharge_summaries');
        Schema::dropIfExists('admission_requests');
        Schema::dropIfExists('bed_assignments');
        Schema::dropIfExists('inpatient_stays');
        Schema::dropIfExists('beds');
        Schema::dropIfExists('wards');
    }
};
