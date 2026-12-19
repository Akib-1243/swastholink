<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Wave 1 of the tables designed in docs/database/data-dictionary.json.
 *
 * 20 tables: account_tokens, mfa_methods, mfa_recovery_codes, feature_flags, maintenance_windows, patient_relationships, patient_identifiers, patient_addresses, patient_contacts, patient_registrations, test_offerings, result_acknowledgements, institutional_profiles, workforce_shifts, equipment_assets, facility_maintenance, response_requests, active_responses, dispatch_events, responders.
 *
 * Columns, types, nullability, defaults and foreign keys come from the design.
 * CHECK constraints, partial unique indexes, exclusion constraints, arrays and
 * append-only triggers are Postgres-only, so they are guarded; the test suite
 * runs on SQLite.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
        }

        Schema::create('account_tokens', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('patient_id')->nullable()->constrained('patients')->restrictOnDelete();
            $table->string('purpose', 24);
            $table->char('destination_digest', 64)->nullable();
            $table->char('token_digest', 64);
            $table->smallInteger('attempts')->default(0);
            $table->timestampTz('expires_at');
            $table->timestampTz('consumed_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['expires_at']);
            $table->index(['user_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE account_tokens ADD CONSTRAINT account_tokens_purpose_enum CHECK (purpose IN ('verify_phone', 'confirm_consent', 'claim_patient'))");
            DB::statement("ALTER TABLE account_tokens ADD CONSTRAINT account_tokens_check_1 CHECK ((attempts >= 0) AND (attempts <= 5))");
            DB::statement("ALTER TABLE account_tokens ADD CONSTRAINT account_tokens_check_2 CHECK (expires_at > created_at)");
            DB::statement("ALTER TABLE account_tokens ADD CONSTRAINT account_tokens_check_3 CHECK (CASE purpose WHEN 'claim_patient' THEN (patient_id IS NOT NULL) WHEN 'verify_phone' THEN ((user_id IS NOT NULL) AND (destination_digest IS NOT NULL)) ELSE ((user_id IS NOT NULL) AND (patient_id IS NOT NULL)) END)");
        }

        Schema::create('mfa_methods', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->string('method_type', 16);
            $table->text('secret_encrypted');
            $table->timestampTz('confirmed_at')->nullable();
            $table->bigInteger('last_used_step')->nullable();
            $table->timestampTz('disabled_at')->nullable();
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE mfa_methods ADD CONSTRAINT mfa_methods_method_type_enum CHECK (method_type IN ('totp'))");
            DB::statement("CREATE UNIQUE INDEX mfa_methods_user_id_method_type_uniq ON mfa_methods (user_id, method_type) WHERE (confirmed_at IS NOT NULL) AND (disabled_at IS NULL)");
        }

        Schema::create('mfa_recovery_codes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->char('code_digest', 64);
            $table->timestampTz('used_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['user_id', 'code_digest']);
        });

        Schema::create('feature_flags', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('flag_key', 100);
            $table->string('description', 255);
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->boolean('enabled')->default(false);
            $table->foreignUuid('changed_by')->constrained('users')->restrictOnDelete();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['changed_by']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX feature_flags_flag_key_workspace_id_uniq ON feature_flags (flag_key, workspace_id) NULLS NOT DISTINCT");
        }

        Schema::create('maintenance_windows', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 200);
            $table->text('message');
            $table->string('affected_area', 64);
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['created_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE maintenance_windows ADD CONSTRAINT maintenance_windows_status_enum CHECK (status IN ('planned', 'active', 'completed', 'cancelled'))");
            DB::statement("ALTER TABLE maintenance_windows ADD CONSTRAINT maintenance_windows_check_1 CHECK (ends_at > starts_at)");
        }

        Schema::create('patient_relationships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('delegate_user_id')->constrained('users')->restrictOnDelete();
            $table->string('relationship_type', 16);
            $table->string('authority', 16);
            $table->boolean('can_view_records')->default(false);
            $table->boolean('can_book_care')->default(false);
            $table->boolean('can_manage_consent')->default(false);
            $table->string('status', 16);
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('approved_at')->nullable();
            $table->timestampTz('valid_from');
            $table->timestampTz('valid_until')->nullable();
            $table->timestampTz('ended_at')->nullable();
            $table->foreignUuid('ended_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['delegate_user_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE patient_relationships ADD CONSTRAINT patient_relationships_relationship_type_enum CHECK (relationship_type IN ('parent', 'child', 'spouse', 'sibling', 'legal_guardian', 'other'))");
            DB::statement("ALTER TABLE patient_relationships ADD CONSTRAINT patient_relationships_authority_enum CHECK (authority IN ('guardian', 'delegate'))");
            DB::statement("ALTER TABLE patient_relationships ADD CONSTRAINT patient_relationships_status_enum CHECK (status IN ('requested', 'active', 'rejected', 'ended'))");
            DB::statement("ALTER TABLE patient_relationships ADD CONSTRAINT patient_relationships_check_1 CHECK (valid_until > valid_from)");
            DB::statement("ALTER TABLE patient_relationships ADD CONSTRAINT patient_relationships_check_2 CHECK ((status <> 'active') OR ((approved_by IS NOT NULL) AND (approved_at IS NOT NULL)))");
            DB::statement("ALTER TABLE patient_relationships ADD CONSTRAINT patient_relationships_check_3 CHECK ((authority <> 'guardian') OR (status <> 'active') OR ((valid_until IS NOT NULL) AND (approved_by <> delegate_user_id)))");
            DB::statement("ALTER TABLE patient_relationships ADD CONSTRAINT patient_relationships_check_4 CHECK ((authority = 'guardian') OR (NOT can_manage_consent))");
            DB::statement("ALTER TABLE patient_relationships ADD CONSTRAINT patient_relationships_check_5 CHECK ((status = 'ended') = (ended_at IS NOT NULL))");
            DB::statement("CREATE UNIQUE INDEX patient_relationships_patient_id_delegate_user_id_uniq ON patient_relationships (patient_id, delegate_user_id) WHERE status in ('requested', 'active')");
        }

        Schema::create('patient_identifiers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->string('identifier_type', 32);
            $table->char('issuing_country', 2)->default('BD');
            $table->text('value_encrypted');
            $table->char('value_digest', 64);
            $table->string('value_last4', 4);
            $table->string('status', 16);
            $table->foreignUuid('recorded_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('verified_at')->nullable();
            $table->string('verification_method', 32)->nullable();
            $table->timestampTz('retired_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE patient_identifiers ADD CONSTRAINT patient_identifiers_identifier_type_enum CHECK (identifier_type IN ('uhid', 'national_id', 'birth_registration', 'passport'))");
            DB::statement("ALTER TABLE patient_identifiers ADD CONSTRAINT patient_identifiers_status_enum CHECK (status IN ('unverified', 'verified', 'retired'))");
            DB::statement("ALTER TABLE patient_identifiers ADD CONSTRAINT patient_identifiers_verification_method_enum CHECK (verification_method IN ('document_seen', 'dghs'))");
            DB::statement("ALTER TABLE patient_identifiers ADD CONSTRAINT patient_identifiers_check_1 CHECK ((status <> 'verified') OR ((verified_at IS NOT NULL) AND (verification_method IS NOT NULL)))");
            DB::statement("ALTER TABLE patient_identifiers ADD CONSTRAINT patient_identifiers_check_2 CHECK ((status = 'retired') = (retired_at IS NOT NULL))");
            DB::statement("CREATE UNIQUE INDEX patient_identifiers_patient_id_identifier_type_issuing_country_uniq ON patient_identifiers (patient_id, identifier_type, issuing_country) WHERE status <> 'retired'");
            DB::statement("CREATE UNIQUE INDEX patient_identifiers_identifier_type_issuing_country_value_digest_uniq ON patient_identifiers (identifier_type, issuing_country, value_digest) WHERE status = 'verified'");
        }

        Schema::create('patient_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->string('address_type', 16);
            $table->foreignUuid('area_id')->nullable()->constrained('administrative_areas')->restrictOnDelete();
            $table->string('line', 300)->nullable();
            $table->string('postal_code', 16)->nullable();
            $table->char('country', 2)->default('BD');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['patient_id', 'address_type']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE patient_addresses ADD CONSTRAINT patient_addresses_address_type_enum CHECK (address_type IN ('present', 'permanent'))");
            DB::statement("ALTER TABLE patient_addresses ADD CONSTRAINT patient_addresses_check_1 CHECK ((country <> 'BD') OR (area_id IS NOT NULL))");
        }

        Schema::create('patient_contacts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->string('relationship', 16);
            $table->string('name', 150);
            $table->string('phone_e164', 16)->nullable();
            $table->boolean('is_emergency')->default(false);
            $table->string('identifier_type', 32)->nullable();
            $table->text('identifier_encrypted')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['patient_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE patient_contacts ADD CONSTRAINT patient_contacts_relationship_enum CHECK (relationship IN ('father', 'mother', 'spouse', 'child', 'sibling', 'guardian', 'other'))");
            DB::statement("ALTER TABLE patient_contacts ADD CONSTRAINT patient_contacts_identifier_type_enum CHECK (identifier_type IN ('uhid', 'national_id', 'birth_registration'))");
            DB::statement("ALTER TABLE patient_contacts ADD CONSTRAINT patient_contacts_check_1 CHECK ((identifier_type IS NULL) = (identifier_encrypted IS NULL))");
            DB::statement("ALTER TABLE patient_contacts ADD CONSTRAINT patient_contacts_check_2 CHECK ((NOT is_emergency) OR (phone_e164 IS NOT NULL))");
        }

        Schema::create('patient_registrations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->string('local_number', 32);
            $table->string('status', 16);
            $table->foreignUuid('registered_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('registered_at');
            $table->timestampTz('ended_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'local_number']);
            $table->unique(['workspace_id', 'patient_id']);
            $table->index(['patient_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE patient_registrations ADD CONSTRAINT patient_registrations_status_enum CHECK (status IN ('active', 'ended'))");
            DB::statement("ALTER TABLE patient_registrations ADD CONSTRAINT patient_registrations_check_1 CHECK ((status = 'ended') = (ended_at IS NOT NULL))");
        }

        Schema::create('test_offerings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('test_id')->constrained('test_catalog')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->smallInteger('turnaround_hours')->nullable();
            $table->text('preparation_text')->nullable();
            $table->boolean('home_collection')->default(false);
            $table->string('publication_status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['facility_id']);
            $table->index(['test_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE test_offerings ADD CONSTRAINT test_offerings_publication_status_enum CHECK (publication_status IN ('draft', 'published', 'suspended'))");
            DB::statement("CREATE UNIQUE INDEX test_offerings_workspace_id_test_id_facility_id_uniq ON test_offerings (workspace_id, test_id, facility_id) NULLS NOT DISTINCT");
        }

        Schema::create('result_acknowledgements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('report_id')->constrained('diagnostic_reports')->restrictOnDelete();
            $table->foreignUuid('observation_id')->nullable()->constrained('observations')->restrictOnDelete();
            $table->string('severity', 16);
            $table->timestampTz('notified_at');
            $table->timestampTz('due_at');
            $table->foreignUuid('acknowledged_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('acknowledged_at')->nullable();
            $table->text('action_taken')->nullable();
            $table->timestampTz('escalated_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['acknowledged_by']);
            $table->index(['due_at']);
            $table->index(['observation_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE result_acknowledgements ADD CONSTRAINT result_acknowledgements_severity_enum CHECK (severity IN ('abnormal', 'critical'))");
            DB::statement("ALTER TABLE result_acknowledgements ADD CONSTRAINT result_acknowledgements_check_1 CHECK ((acknowledged_at is null) = (acknowledged_by is null))");
            DB::statement("CREATE UNIQUE INDEX result_acknowledgements_report_id_observation_id_uniq ON result_acknowledgements (report_id, observation_id) NULLS NOT DISTINCT");
        }

        Schema::create('institutional_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained('organizations')->restrictOnDelete();
            $table->string('institution_code', 64);
            $table->string('ownership', 16);
            $table->integer('licensed_beds')->nullable();
            $table->boolean('emergency_available')->default(false);
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['institution_code']);
            $table->unique(['organization_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE institutional_profiles ADD CONSTRAINT institutional_profiles_ownership_enum CHECK (ownership IN ('government', 'private', 'ngo', 'military'))");
            DB::statement("ALTER TABLE institutional_profiles ADD CONSTRAINT institutional_profiles_status_enum CHECK (status IN ('active', 'inactive'))");
            DB::statement("ALTER TABLE institutional_profiles ADD CONSTRAINT institutional_profiles_check_1 CHECK (licensed_beds >= 0)");
        }

        Schema::create('workforce_shifts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('membership_id')->constrained('memberships')->restrictOnDelete();
            $table->foreignUuid('department_id')->nullable()->constrained('departments')->restrictOnDelete();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->string('shift_type', 16);
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['department_id']);
            $table->index(['membership_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE workforce_shifts ADD CONSTRAINT workforce_shifts_shift_type_enum CHECK (shift_type IN ('regular', 'on_call', 'overtime'))");
            DB::statement("ALTER TABLE workforce_shifts ADD CONSTRAINT workforce_shifts_status_enum CHECK (status IN ('planned', 'confirmed', 'worked', 'absent', 'cancelled'))");
            DB::statement("ALTER TABLE workforce_shifts ADD CONSTRAINT workforce_shifts_check_1 CHECK (ends_at > starts_at)");
            // No overlapping times (starts_at, ends_at) for the same membership_id
            DB::statement("ALTER TABLE workforce_shifts ADD CONSTRAINT workforce_shifts_no_overlap EXCLUDE USING gist ((COALESCE(membership_id::text, '')) WITH =, tstzrange(starts_at, ends_at) WITH &&)");
        }

        Schema::create('equipment_assets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('department_id')->nullable()->constrained('departments')->restrictOnDelete();
            $table->string('asset_code', 64);
            $table->string('name', 150);
            $table->string('equipment_type', 64);
            $table->string('serial_number', 100)->nullable();
            $table->date('purchased_on')->nullable();
            $table->date('next_service_on')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['facility_id', 'asset_code']);
            $table->index(['department_id']);
            $table->index(['next_service_on']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE equipment_assets ADD CONSTRAINT equipment_assets_status_enum CHECK (status IN ('in_use', 'maintenance', 'broken', 'retired'))");
        }

        Schema::create('facility_maintenance', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('equipment_id')->nullable()->constrained('equipment_assets')->restrictOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('priority', 16);
            $table->foreignUuid('reported_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('due_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['assigned_to']);
            $table->index(['equipment_id']);
            $table->index(['facility_id']);
            $table->index(['reported_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE facility_maintenance ADD CONSTRAINT facility_maintenance_priority_enum CHECK (priority IN ('low', 'normal', 'urgent'))");
            DB::statement("ALTER TABLE facility_maintenance ADD CONSTRAINT facility_maintenance_status_enum CHECK (status IN ('open', 'in_progress', 'done', 'cancelled'))");
            DB::statement("ALTER TABLE facility_maintenance ADD CONSTRAINT facility_maintenance_check_1 CHECK ((status = 'done') = (completed_at is not null))");
        }

        Schema::create('response_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->nullable()->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('requester_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('request_number', 32);
            $table->text('callback_phone_encrypted');
            $table->text('location_text_encrypted');
            $table->foreignUuid('area_id')->nullable()->constrained('administrative_areas')->restrictOnDelete();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->integer('accuracy_m')->nullable();
            $table->text('situation_text_encrypted')->nullable();
            $table->timestampTz('requested_at');
            $table->string('idempotency_key', 128);
            $table->timestampTz('cancelled_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['idempotency_key']);
            $table->unique(['request_number']);
            $table->index(['area_id']);
            $table->index(['patient_id']);
            $table->index(['requester_id']);
            $table->index(['status', 'requested_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE response_requests ADD CONSTRAINT response_requests_status_enum CHECK (status IN ('submitted', 'accepted', 'dispatched', 'completed', 'declined', 'cancelled'))");
            DB::statement("ALTER TABLE response_requests ADD CONSTRAINT response_requests_check_1 CHECK ((latitude is null) = (longitude is null) and (status = 'cancelled') = (cancelled_at is not null))");
        }

        Schema::create('active_responses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_id')->constrained('response_requests')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('accepted_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('accepted_at');
            $table->timestampTz('on_scene_at')->nullable();
            $table->timestampTz('ended_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['accepted_by']);
            $table->index(['request_id']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE active_responses ADD CONSTRAINT active_responses_status_enum CHECK (status IN ('accepted', 'dispatched', 'on_scene', 'transporting', 'handed_over', 'ended', 'cancelled'))");
            DB::statement("ALTER TABLE active_responses ADD CONSTRAINT active_responses_check_1 CHECK ((status in ('ended','cancelled')) = (ended_at is not null))");
            DB::statement("CREATE UNIQUE INDEX active_responses_request_id_uniq ON active_responses (request_id) WHERE status <> ALL ((ARRAY['ended', 'cancelled']))");
        }

        Schema::create('dispatch_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_id')->constrained('response_requests')->restrictOnDelete();
            $table->foreignUuid('response_id')->nullable()->constrained('active_responses')->restrictOnDelete();
            $table->foreignUuid('dispatcher_id')->constrained('users')->restrictOnDelete();
            $table->string('event_type', 64);
            $table->text('note')->nullable();
            $table->timestampTz('occurred_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['dispatcher_id']);
            $table->index(['request_id', 'occurred_at']);
            $table->index(['response_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE TRIGGER preserve_dispatch_events BEFORE UPDATE OR DELETE ON dispatch_events FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()");
        }

        Schema::create('responders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('membership_id')->constrained('memberships')->restrictOnDelete();
            $table->foreignUuid('professional_id')->nullable()->constrained('professionals')->restrictOnDelete();
            $table->string('responder_type', 16);
            $table->date('certification_expires_on')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['membership_id']);
            $table->index(['professional_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE responders ADD CONSTRAINT responders_responder_type_enum CHECK (responder_type IN ('driver', 'paramedic', 'nurse', 'doctor', 'dispatcher'))");
            DB::statement("ALTER TABLE responders ADD CONSTRAINT responders_status_enum CHECK (status IN ('available', 'on_duty', 'off_duty', 'suspended'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('responders');
        Schema::dropIfExists('dispatch_events');
        Schema::dropIfExists('active_responses');
        Schema::dropIfExists('response_requests');
        Schema::dropIfExists('facility_maintenance');
        Schema::dropIfExists('equipment_assets');
        Schema::dropIfExists('workforce_shifts');
        Schema::dropIfExists('institutional_profiles');
        Schema::dropIfExists('result_acknowledgements');
        Schema::dropIfExists('test_offerings');
        Schema::dropIfExists('patient_registrations');
        Schema::dropIfExists('patient_contacts');
        Schema::dropIfExists('patient_addresses');
        Schema::dropIfExists('patient_identifiers');
        Schema::dropIfExists('patient_relationships');
        Schema::dropIfExists('maintenance_windows');
        Schema::dropIfExists('feature_flags');
        Schema::dropIfExists('mfa_recovery_codes');
        Schema::dropIfExists('mfa_methods');
        Schema::dropIfExists('account_tokens');
    }
};
